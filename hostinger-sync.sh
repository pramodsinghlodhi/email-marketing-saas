#!/bin/bash
# Fixed Hostinger Sync Script with Remote Fixes

# Load configuration
if [ -f .env.deploy ]; then
    export $(cat .env.deploy | grep -v '#' | awk '/=/ {print $1}')
    source .env.deploy
else
    echo "Error: .env.deploy file not found."
    exit 1
fi

SSH_OPTS="-p $DEPLOY_PORT -i $SSH_KEY_PATH"
SCP_OPTS="-P $DEPLOY_PORT -i $SSH_KEY_PATH"

echo "=========================================="
echo "Starting One-Click Sync to Hostinger..."
echo "Target: $DEPLOY_USER@$DEPLOY_HOST"
echo "=========================================="

# 1. Sync Files
echo "[1/4] Syncing Files..."
rsync -avz --exclude-from='.deployignore' -e "ssh $SSH_OPTS" ./ $DEPLOY_USER@$DEPLOY_HOST:$DEPLOY_PATH

# 2. Sync Database
echo "[2/4] Syncing Database..."
DUMP_FILE="dump_$(date +%Y%m%d_%H%M%S).sql"
php export_db.php "127.0.0.1" "$LOCAL_DB_USER" "$LOCAL_DB_PASS" "$LOCAL_DB_NAME" > $DUMP_FILE
scp $SCP_OPTS $DUMP_FILE $DEPLOY_USER@$DEPLOY_HOST:$DEPLOY_PATH/$DUMP_FILE
ssh $SSH_OPTS $DEPLOY_USER@$DEPLOY_HOST "mysql -u $REMOTE_DB_USER -p'$REMOTE_DB_PASS' $REMOTE_DB_NAME < $DEPLOY_PATH/$DUMP_FILE && rm $DEPLOY_PATH/$DUMP_FILE"
rm $DUMP_FILE

# 3. Apply Remote Fixes (Permissions & Caches)
echo "[3/4] Applying Remote Fixes..."
REMOTE_PHP="/opt/alt/php82/usr/bin/php"
ssh $SSH_OPTS $DEPLOY_USER@$DEPLOY_HOST "
    echo 'Setting permissions...'
    find $DEPLOY_PATH -type d -exec chmod 755 {} \;
    find $DEPLOY_PATH -type f -exec chmod 644 {} \;
    chmod -R 775 $DEPLOY_PATH/storage $DEPLOY_PATH/bootstrap/cache

    echo 'Clearing/Optimizing Laravel...'
    cd $DEPLOY_PATH
    $REMOTE_PHP artisan migrate --force
    $REMOTE_PHP artisan optimize:clear
    $REMOTE_PHP artisan config:cache
    $REMOTE_PHP artisan route:cache
    $REMOTE_PHP artisan view:cache
"

echo "=========================================="
echo "Deployment Complete!"
echo "=========================================="
