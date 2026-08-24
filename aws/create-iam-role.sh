#!/bin/bash
# ============================================================
# Creates an IAM Role + instance profile for the EC2 app
# server, scoped to least-privilege access (S3 + CloudWatch
# only). Attach this role to the EC2 instance instead of
# embedding access keys in code.
# ============================================================
set -e
ROLE_NAME="StudentAppServerRole"

cat > /tmp/trust-policy.json << 'TRUST'
{
  "Version": "2012-10-17",
  "Statement": [{
    "Effect": "Allow",
    "Principal": {"Service": "ec2.amazonaws.com"},
    "Action": "sts:AssumeRole"
  }]
}
TRUST

echo "Creating IAM role: $ROLE_NAME"
aws iam create-role \
    --role-name "$ROLE_NAME" \
    --assume-role-policy-document file:///tmp/trust-policy.json

echo "Attaching least-privilege policy for S3 + CloudWatch"
aws iam put-role-policy \
    --role-name "$ROLE_NAME" \
    --policy-name StudentAppS3AndCloudWatchAccess \
    --policy-document file://setup-iam-policy.json

echo "Creating instance profile and attaching role"
aws iam create-instance-profile --instance-profile-name "$ROLE_NAME"
aws iam add-role-to-instance-profile \
    --instance-profile-name "$ROLE_NAME" \
    --role-name "$ROLE_NAME"

echo "Done. Attach '$ROLE_NAME' instance profile to your EC2 instance:"
echo "aws ec2 associate-iam-instance-profile --instance-id <ID> --iam-instance-profile Name=$ROLE_NAME"
