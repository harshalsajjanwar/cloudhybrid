<?php
/**
 * AWS SDK for PHP configuration.
 * Used by includes/S3Uploader.php to talk to Amazon S3.
 *
 * IMPORTANT (security): On EC2, prefer attaching an IAM Role to the
 * instance (see aws/setup-iam-policy.json) instead of hardcoding keys.
 * The SDK will then pick up credentials automatically from the
 * instance metadata service - no keys needed in code at all.
 *
 * For the on-prem Ubuntu server (no IAM role available), credentials
 * are read from environment variables / the shared AWS credentials
 * file (~/.aws/credentials) created via `aws configure`.
 */

require __DIR__ . '/../vendor/autoload.php'; // composer install aws/aws-sdk-php

use Aws\S3\S3Client;

define('AWS_REGION', getenv('AWS_REGION') ?: 'us-east-1');
define('S3_BUCKET', getenv('S3_BUCKET') ?: 'student-management-files-bucket');

function getS3Client() {
    $config = [
        'version' => 'latest',
        'region'  => AWS_REGION,
    ];

    // Only used when running on-prem without an IAM role.
    // On EC2 with an attached IAM role, leave these out entirely.
    $key    = getenv('AWS_ACCESS_KEY_ID');
    $secret = getenv('AWS_SECRET_ACCESS_KEY');
    if ($key && $secret) {
        $config['credentials'] = [
            'key'    => $key,
            'secret' => $secret,
        ];
    }

    return new S3Client($config);
}
