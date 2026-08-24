#!/bin/bash
# ============================================================
# Sets up basic CloudWatch monitoring/alarms for the
# hybrid deployment: EC2 CPU, RDS storage/connections.
# Replace resource IDs and the SNS topic ARN before running.
# ============================================================
set -e

EC2_INSTANCE_ID="i-xxxxxxxxxxxxxxxxx"
DB_INSTANCE_ID="studentdb"
SNS_TOPIC_ARN="arn:aws:sns:us-east-1:123456789012:student-app-alerts"
REGION="us-east-1"

echo "Alarm: EC2 CPU > 80% for 5 minutes"
aws cloudwatch put-metric-alarm \
    --alarm-name "StudentApp-EC2-HighCPU" \
    --metric-name CPUUtilization --namespace AWS/EC2 \
    --statistic Average --period 300 --threshold 80 \
    --comparison-operator GreaterThanThreshold --evaluation-periods 1 \
    --dimensions Name=InstanceId,Value="$EC2_INSTANCE_ID" \
    --alarm-actions "$SNS_TOPIC_ARN" \
    --region "$REGION"

echo "Alarm: RDS free storage < 2GB"
aws cloudwatch put-metric-alarm \
    --alarm-name "StudentApp-RDS-LowStorage" \
    --metric-name FreeStorageSpace --namespace AWS/RDS \
    --statistic Average --period 300 --threshold 2147483648 \
    --comparison-operator LessThanThreshold --evaluation-periods 1 \
    --dimensions Name=DBInstanceIdentifier,Value="$DB_INSTANCE_ID" \
    --alarm-actions "$SNS_TOPIC_ARN" \
    --region "$REGION"

echo "Alarm: RDS connections > 50"
aws cloudwatch put-metric-alarm \
    --alarm-name "StudentApp-RDS-HighConnections" \
    --metric-name DatabaseConnections --namespace AWS/RDS \
    --statistic Average --period 300 --threshold 50 \
    --comparison-operator GreaterThanThreshold --evaluation-periods 1 \
    --dimensions Name=DBInstanceIdentifier,Value="$DB_INSTANCE_ID" \
    --alarm-actions "$SNS_TOPIC_ARN" \
    --region "$REGION"

echo "CloudWatch alarms created."
