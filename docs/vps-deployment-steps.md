# SportVibes VPS Deployment Guide

**Target Server:** 27.0.173.132:/var/www/sportvibes  
**Deployment Date:** December 4, 2026  
**Key Fix:** Routing support notifications to consultas instead of orders

---

## Phase 1: Local Verification (Before Pushing)

### Step 1.1: Verify Git Status
Ensure all changes are committed and working tree is clean:

```bash
cd c:\Proyecto\ SportVibes
git status
```

**Expected output:**
```
On branch main
Your branch is ahead of 'origin/main' by [N] commits.
nothing to commit, working tree clean
```

### Step 1.2: List Recent Commits
Review the commits being deployed:

```bash
git log --oneline -10
```

**Expected commits to verify:**
- `Fix: Reorder Mailer parameters to maintain backward compatibility`
- `Fix: Route support notifications to consultas instead of pedidos`
- `data: export exact local test data with correct pedido_id mappings`

### Step 1.3: Verify Migration File Exists
Confirm the database migration is present:

```bash
dir database\migrations\add_consulta_id_to_notificaciones.sql
```

**Expected:** File should exist and contain the migration SQL

---

## Phase 2: Push to GitHub

### Step 2.1: Push All Commits to Main
Push the local commits to the remote repository:

```bash
git push origin main
```

**Expected output:**
```
Counting objects: ...
Compressing objects: ...
Writing objects: ...
Total [N] (delta M), reused 0 (delta 0), pack-reused 0
To github.com:...
   [commit-hash] .. [new-commit-hash] main -> main
```

**Note:** Ensure there are no authentication errors. If you encounter SSH key issues:
- Verify SSH key is loaded: `ssh-add -l`
- If needed, add your key: `ssh-add ~/.ssh/id_rsa`

---

## Phase 3: VPS Deployment

### Step 3.1: Connect to VPS via SSH
Establish SSH connection to the production server:

```bash
ssh root@27.0.173.132
```

**If you encounter connection issues:**
- Check VPS IP is correct: `27.0.173.132`
- Verify SSH key is configured for the VPS user
- Check firewall allows port 22

### Step 3.2: Navigate to Application Directory
Once connected, go to the application root:

```bash
cd /var/www/sportvibes
```

**Verify you're in the correct directory:**
```bash
pwd
ls -la | head -20
```

**Expected files:**
- `app/` directory
- `database/` directory
- `public/` directory
- `.env` file (should NOT be in git)
- `composer.json`

### Step 3.3: Pull Latest Changes from GitHub
Fetch and merge the new commits:

```bash
git pull origin main
```

**Expected output:**
```
remote: Counting objects: ...
remote: Compressing objects: ...
Unpacking objects: ...
Updating [old-hash]..[new-hash]
Fast-forward
 ... files changed, ... insertions(+), ... deletions(-)
```

**If you encounter issues:**
- **Merge conflict:** Manually resolve conflicts, then `git add .` and `git commit -m "resolve merge conflicts"`
- **Uncommitted changes:** Stash with `git stash`, pull, then `git stash pop` to reapply
- **Permission denied:** Ensure VPS user has git SSH key configured

### Step 3.4: Apply Database Migration
Execute the migration to add `consulta_id` column to notifications table:

```bash
mysql -u root < database/migrations/add_consulta_id_to_notificaciones.sql
```

**Expected output:**
```
Query OK, 0 rows affected (X.XX sec)
```

**If you get "table doesn't exist" error:**
- Verify database credentials in `.env` file
- Run: `mysql -u root -e "SHOW DATABASES;"`
- Confirm `sportvibes` database exists

**If column already exists error:**
- This is normal and expected (migration includes idempotent check)
- Safe to proceed

### Step 3.5: Verify Migration Applied Successfully
Check that the new column was added to the notificaciones table:

```bash
mysql -u root sportvibes -e "DESCRIBE notificaciones;" | grep -E "id|pedido_id|consulta_id"
```

**Expected output:**
```
| id                | int(10) unsigned    | NO   | PRI | NULL    | auto_increment |
| pedido_id         | int(10) unsigned    | YES  | MUL | NULL    |                |
| consulta_id       | int(10) unsigned    | YES  | MUL | NULL    |                |
```

**Key verifications:**
- ✅ `pedido_id` column exists (for order notifications)
- ✅ `consulta_id` column exists (for support consultation notifications)
- ✅ Both are nullable (INT ... NULL)
- ✅ Both have indexes (MUL = Multiple/Foreign Key)

### Step 3.6: Verify Web Application Loads
Test that the application responds correctly:

```bash
curl -I http://127.0.0.1:8000
```

Or from your local machine (replace with actual domain if applicable):
```bash
curl -I http://27.0.173.132
```

**Expected output:**
```
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8
```

---

## Phase 4: Functional Verification

### Step 4.1: Create Test Support Consultation Response
Via the web interface (admin panel or API):

1. Log in as administrator
2. Navigate to Consultas/Support section
3. Find an existing support consultation or create a test one
4. Add a response/reply from admin

**Expected:** A notification should be generated and stored in the `notificaciones` table

### Step 4.2: Verify Support Notification Links Correctly
Check the generated notification in the database:

```bash
mysql -u root sportvibes -e "SELECT id, tipo, pedido_id, consulta_id, link, usuario_id FROM notificaciones WHERE tipo='soporte' ORDER BY id DESC LIMIT 5;"
```

**Expected output:**
```
| id  | tipo    | pedido_id | consulta_id | link            | usuario_id |
| 123 | soporte | NULL      | 45          | consultas/45    | 12         |
```

**Verify:**
- ✅ `pedido_id` is **NULL** for support notifications
- ✅ `consulta_id` is populated with the consultation ID
- ✅ `link` field contains correct path: `/consultas/{id}` not `/pedidos/{id}`

### Step 4.3: Test Clicking Support Notification in Application
From a user browser:

1. Log in to the application
2. Navigate to Notifications
3. Click on a support notification

**Expected:**
- ✅ Browser navigates to `/consultas/{id}` (support consultation view)
- ✅ Correct consultation details display
- ✅ Not redirected to order page

### Step 4.4: Verify Existing Order Notifications Still Work
Create a test order notification and verify it still links correctly:

Via database or through normal order process:
```bash
mysql -u root sportvibes -e "SELECT id, tipo, pedido_id, consulta_id, link FROM notificaciones WHERE tipo='orden' ORDER BY id DESC LIMIT 5;"
```

**Expected output:**
```
| id  | tipo  | pedido_id | consulta_id | link          | usuario_id |
| 124 | orden | 56        | NULL        | pedidos/56    | 12         |
```

**Verify:**
- ✅ `pedido_id` is populated
- ✅ `consulta_id` is **NULL** for order notifications
- ✅ `link` field contains correct path: `/pedidos/{id}`

**From application:**
1. Click on an order notification
2. Expected: Browser navigates to `/pedidos/{id}` (order detail view)

---

## Troubleshooting Guide

### Issue: "ERROR 1050 (42S01): Table 'notificaciones' already exists"
**Cause:** Migration ran successfully before  
**Solution:** This error indicates the migration completed. Continue with verification.

### Issue: "Git: Permission denied (publickey)"
**Cause:** SSH key not configured on VPS or no access to repository  
**Solution:**
```bash
# On VPS, ensure git SSH key is configured
ssh-keygen -t rsa -b 4096 -f ~/.ssh/id_rsa
# Add public key to GitHub deploy keys or user account
cat ~/.ssh/id_rsa.pub
```

### Issue: "MySQL: Access denied for user 'root'@'localhost'"
**Cause:** Wrong MySQL credentials or MySQL not running  
**Solution:**
```bash
# Check MySQL is running
sudo systemctl status mysql
# Verify .env file has correct credentials
grep DB_ .env
```

### Issue: "Notification links still point to /pedidos instead of /consultas"
**Cause:** Application not reloaded after code changes  
**Solution:**
```bash
# Restart web server
sudo systemctl restart apache2
# Or if using Nginx
sudo systemctl restart nginx
# Or if using PHP built-in server, stop and restart
```

### Issue: "Some notifications show 'No consulta found' or 'Consulta not found'"
**Cause:** Old notifications in database have NULL `consulta_id` (expected behavior)  
**Solution:** This is normal. Old support notifications reference deleted consultations.
- New notifications will have correct `consulta_id`
- No action needed; old notifications will eventually archive

---

## Rollback Procedure (If Needed)

If issues occur after deployment, follow these steps:

### Step 1: Identify the Problem
Check error logs:
```bash
tail -f /var/log/apache2/error.log
# Or
tail -f /var/log/nginx/error.log
# Or application logs
tail -f /var/www/sportvibes/storage/logs/error.log
```

### Step 2: Revert Git Changes (If Code is the Issue)
```bash
# Check what commit to revert to
git log --oneline -5

# Revert to previous stable commit
git revert [commit-hash]
# Or hard reset (destructive, only if necessary)
# git reset --hard origin/main~1
```

### Step 3: Revert Database Migration (If Needed)
The migration adds a column that doesn't break existing functionality. To revert:
```bash
# Back up current database first
mysqldump -u root sportvibes > /tmp/sportvibes_backup_$(date +%s).sql

# Remove the column (destructive, only if critical issue)
# mysql -u root sportvibes -e "ALTER TABLE notificaciones DROP COLUMN consulta_id;"
```

### Step 4: Restart Services
```bash
sudo systemctl restart apache2  # or nginx
sudo systemctl restart php-fpm  # if using Nginx
sudo systemctl restart mysql
```

---

## Post-Deployment Checklist

- [ ] Git status shows commits pushed to origin/main
- [ ] SSH connection to VPS successful
- [ ] Git pull completes without errors
- [ ] Migration SQL executes successfully
- [ ] `DESCRIBE notificaciones;` shows both `pedido_id` and `consulta_id` columns
- [ ] Web application loads (HTTP 200)
- [ ] Support notifications have NULL `pedido_id` and valid `consulta_id`
- [ ] Support notification links work and point to `/consultas/{id}`
- [ ] Order notifications have valid `pedido_id` and NULL `consulta_id`
- [ ] Order notification links work and point to `/pedidos/{id}`
- [ ] No errors in application logs
- [ ] No errors in MySQL logs

---

## Additional Notes

**Database Credentials:**
- Ensure `.env` file on VPS has correct MySQL credentials
- Never commit `.env` to git
- Use environment variables or separate config file for sensitive data

**Backup Recommendation:**
Before running migration in production, always backup:
```bash
mysqldump -u root sportvibes > /tmp/sportvibes_backup_$(date +%Y%m%d_%H%M%S).sql
```

**Migration Idempotency:**
The migration includes a check (`IF NOT EXISTS` equivalent) so it's safe to run multiple times. If the column already exists, the migration will skip the ALTER TABLE statement.

**Performance:**
Adding a nullable column with foreign key to an existing table is generally a low-impact operation. Existing rows will have NULL values for `consulta_id`, which is expected.

---

## Support

For issues during deployment:
1. Check logs (application and MySQL)
2. Review this troubleshooting section
3. Verify all connectivity (SSH, MySQL, web server)
4. Contact DevOps if infrastructure issues occur

**Last Updated:** December 4, 2026  
**Deployment Version:** 1.0
