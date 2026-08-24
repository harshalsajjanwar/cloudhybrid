#!/bin/bash
# ============================================================
# Creates and configures the S3 bucket used for student files.
# Run once, from a machine with AWS CLI configured
# (aws configure) with sufficient permissions.
# ============================================================
set -e

BUCKET_NAME="student-management-files-bucket-$(date +%s)"
REGION="us-east-1"

echo "Creating S3 bucket: $BUCKET_NAME in $REGION"
aws s3api create-bucket \
    --bucket "$BUCKET_NAME" \
    --region "$REGION"

echo "Blocking all public access (files served via pre-signed URLs only)"
aws s3api put-public-access-block \
    --bucket "$BUCKET_NAME" \
    --public-access-block-configuration \
    BlockPublicAcls=true,IgnorePublicAcls=true,BlockPublicPolicy=true,RestrictPublicBuckets=true

echo "Enabling default server-side encryption (AES256)"
aws s3api put-bucket-encryption \
    --bucket "$BUCKET_NAME" \
    --server-side-encryption-configuration '{
        "Rules": [{"ApplyServerSideEncryptionByDefault": {"SSEAlgorithm": "AES256"}}]
    }'

echo "Enabling versioning (protects against accidental overwrite/delete)"
aws s3api put-bucket-versioning \
    --bucket "$BUCKET_NAME" \
    --versioning-configuration Status=Enabled

echo ""
echo "Done. Set this in your .env file:"
echo "S3_BUCKET=$BUCKET_NAME"
