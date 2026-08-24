# Hybrid Cloud Student Management System (AWS)

A student management web application that demonstrates a **hybrid cloud architecture**:
the application server can run on an on-premises Ubuntu VM (VirtualBox/VMware) *or*
on Amazon EC2, while the database and file storage live in AWS (RDS + S3). This mirrors
a real-world scenario where an organization keeps its app server in-house but offloads
data storage and heavy lifting to the cloud.

## Architecture

```
 ┌─────────────────────────┐         ┌───────────────────────────────────┐
 │   On-Prem Ubuntu Server  │         │              AWS Cloud             │
 │   (VirtualBox / VMware)  │         │                                     │
 │                          │  HTTPS  │   ┌─────────────┐   ┌────────────┐ │
 │  Apache + PHP 8          │◄───────►│   │  Amazon RDS  │   │  Amazon S3  │ │
 │  Student Mgmt App        │  MySQL  │   │  (MySQL 8.0) │   │  (Files)    │ │
 │                          │  :3306  │   └─────────────┘   └────────────┘ │
 │  (or deploy the SAME     │         │                                     │
 │   app on Amazon EC2)     │  API    │   ┌─────────────┐   ┌────────────┐ │
 │                          │◄───────►│   │  CloudWatch  │   │    IAM     │ │
 └─────────────────────────┘         │   │ (Monitoring) │   │ (Security) │ │
                                      │   └─────────────┘   └────────────┘ │
                                      └───────────────────────────────────┘
```

**Why hybrid?** The app tier can be swapped between on-prem and EC2 without any code
changes — all AWS resource locations (RDS endpoint, S3 bucket) are read from
environment variables (`.env`), and credentials are resolved automatically via an
IAM Role when running on EC2, or via `aws configure` when running on-prem.

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5, Bootstrap Icons |
| Backend | PHP 8 (PDO, procedural + light OOP) |
| Database | Amazon RDS for MySQL 8.0 |
| File Storage | Amazon S3 (private bucket, pre-signed URLs) |
| Compute (optional) | Amazon EC2 |
| Monitoring | Amazon CloudWatch (alarms for EC2 CPU, RDS storage/connections) |
| Security | IAM roles/policies (least privilege) |
| Tooling | AWS CLI, Composer, AWS SDK for PHP |
| On-prem host | Ubuntu Server 22.04/24.04 in VirtualBox or VMware |

## Project Structure

```
student-management-system/
├── config/
│   ├── db.php              # RDS/MySQL connection (env-driven)
│   └── aws-config.php      # S3 client factory
├── includes/
│   ├── auth.php            # Session-based login
│   ├── functions.php       # Student/course/file DB helpers
│   ├── S3Uploader.php      # Upload/presign/delete S3 objects
│   ├── header.php / navbar.php / footer.php
├── public/                 # Web root (point Apache DocumentRoot here)
│   ├── index.php           # Login page
│   ├── dashboard.php
│   ├── students.php        # List + search
│   ├── add_student.php
│   ├── edit_student.php
│   ├── delete_student.php
│   ├── upload_file.php     # S3 upload + presigned download links
│   └── logout.php
├── assets/css/style.css, assets/js/script.js
├── database/schema.sql     # Run against RDS to create tables + seed data
├── aws/
│   ├── setup-s3.sh             # Create private, encrypted, versioned bucket
│   ├── setup-rds.sh            # Create MySQL RDS instance + security group
│   ├── setup-iam-policy.json   # Least-privilege S3 + CloudWatch policy
│   ├── create-iam-role.sh      # IAM role + instance profile for EC2
│   └── cloudwatch-alarms.sh    # CPU / storage / connection alarms
├── deployment/
│   ├── apache-vhost.conf
│   └── deploy-on-prem.sh   # Provisions Ubuntu Server end-to-end
├── composer.json           # aws/aws-sdk-php dependency
├── .env.example
└── database/schema.sql
```

## Setup Guide

### 1. Provision AWS resources
```bash
cd aws
./setup-s3.sh          # note the bucket name it prints
./setup-rds.sh         # note the RDS endpoint it prints (takes ~10 min)
./create-iam-role.sh   # only needed if deploying app on EC2
./cloudwatch-alarms.sh # optional, edit resource IDs first
```

### 2. Load the database schema
```bash
mysql -h <RDS_ENDPOINT> -u admin -p < database/schema.sql
```

### 3. Deploy the app
**Option A — On-premises Ubuntu Server (VirtualBox/VMware):**
```bash
cd deployment
sudo ./deploy-on-prem.sh
```
Then on the server:
```bash
aws configure                     # set access key/secret for S3 access
cp .env.example .env              # fill in DB_HOST, S3_BUCKET, etc.
```

**Option B — Amazon EC2:**
Launch an EC2 instance, attach the `StudentAppServerRole` IAM instance profile
created in step 1, then run `deployment/deploy-on-prem.sh` on the instance.
Because the IAM role is attached, you can leave `AWS_ACCESS_KEY_ID` /
`AWS_SECRET_ACCESS_KEY` blank in `.env` — the SDK picks up credentials
automatically.

### 4. Install PHP dependencies
```bash
composer install
```

### 5. Log in
Visit the app in a browser → default login `admin` / `Admin@123` (change this
immediately via the `users` table in production).

## Security Notes
- The S3 bucket blocks all public access; files are served only through
  15-minute pre-signed URLs generated server-side.
- IAM policy in `aws/setup-iam-policy.json` grants only the S3 and CloudWatch
  actions the app actually needs — no wildcard `*` resource access.
- Database credentials and bucket names are never hardcoded — they're loaded
  from `.env` / environment variables, keeping the on-prem and EC2 deployments
  identical in code.
- Passwords are hashed with PHP's `password_hash()` (bcrypt); all SQL uses
  parameterized PDO statements to prevent injection.

## Monitoring
`aws/cloudwatch-alarms.sh` sets up three baseline alarms: high EC2 CPU, low RDS
free storage, and high RDS connection count, each notifying an SNS topic you
configure. Extend this with custom CloudWatch metrics from the PHP app (e.g.
failed login attempts) using `cloudwatch:PutMetricData`, already permitted in
the IAM policy.

## Possible Extensions
- Add Amazon Cognito for authentication instead of the local `users` table.
- Put the app behind an Application Load Balancer + Auto Scaling Group for a
  fully cloud-native deployment.
- Add AWS Backup for automated RDS snapshots.
- Use CloudFront in front of S3 for faster file delivery.
