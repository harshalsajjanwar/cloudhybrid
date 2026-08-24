#!/bin/bash
# ============================================================
# Creates an Amazon RDS MySQL instance for the Student
# Management System. Adjust values as needed.
# ============================================================
set -e

DB_INSTANCE_ID="studentdb"
DB_NAME="student_management"
DB_USERNAME="admin"
DB_PASSWORD="ChangeMe_StrongPass123!"   # replace before running
DB_INSTANCE_CLASS="db.t3.micro"          # free-tier eligible
ENGINE="mysql"
ENGINE_VERSION="8.0"
ALLOCATED_STORAGE=20
REGION="us-east-1"

echo "Creating RDS security group..."
SG_ID=$(aws ec2 create-security-group \
    --group-name student-db-sg \
    --description "Allow MySQL access to Student Management RDS" \
    --query 'GroupId' --output text --region "$REGION")

# Allow inbound MySQL (3306) only from your on-prem/EC2 IP - replace 0.0.0.0/0 with your IP/CIDR
aws ec2 authorize-security-group-ingress \
    --group-id "$SG_ID" \
    --protocol tcp --port 3306 --cidr 0.0.0.0/0 \
    --region "$REGION"

echo "Creating RDS MySQL instance (this takes several minutes)..."
aws rds create-db-instance \
    --db-instance-identifier "$DB_INSTANCE_ID" \
    --db-name "$DB_NAME" \
    --master-username "$DB_USERNAME" \
    --master-user-password "$DB_PASSWORD" \
    --db-instance-class "$DB_INSTANCE_CLASS" \
    --engine "$ENGINE" \
    --engine-version "$ENGINE_VERSION" \
    --allocated-storage "$ALLOCATED_STORAGE" \
    --vpc-security-group-ids "$SG_ID" \
    --publicly-accessible \
    --backup-retention-period 7 \
    --region "$REGION"

echo "Waiting for the instance to become available..."
aws rds wait db-instance-available --db-instance-identifier "$DB_INSTANCE_ID" --region "$REGION"

ENDPOINT=$(aws rds describe-db-instances \
    --db-instance-identifier "$DB_INSTANCE_ID" \
    --query 'DBInstances[0].Endpoint.Address' --output text --region "$REGION")

echo ""
echo "RDS instance ready."
echo "DB_HOST=$ENDPOINT"
echo "DB_NAME=$DB_NAME"
echo "DB_USER=$DB_USERNAME"
echo "DB_PASS=$DB_PASSWORD"
echo ""
echo "Next: mysql -h $ENDPOINT -u $DB_USERNAME -p < ../database/schema.sql"
