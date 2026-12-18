resource "random_string" "random" {
  length  = 6
  special = false
  upper   = false
}

resource "aws_secretsmanager_secret" "apache_cert" {
  name = "apache_cert_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "apache_cert" {
  secret_id                = aws_secretsmanager_secret.apache_cert.id
  secret_string_wo         = var.apache_cert
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "apache_key" {
  name = "apache_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "apache_key" {
  secret_id                = aws_secretsmanager_secret.apache_key.id
  secret_string_wo         = var.apache_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "default_notify_api_key" {
  name = "default_notify_api_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "default_notify_api_key" {
  secret_id                = aws_secretsmanager_secret.default_notify_api_key.id
  secret_string_wo         = var.default_notify_api_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "encryption_key" {
  name = "encryption_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "encryption_key" {
  secret_id                = aws_secretsmanager_secret.encryption_key.id
  secret_string_wo         = var.encryption_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wpml_site_key" {
  name = "wpml_site_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wpml_site_key" {
  secret_id                = aws_secretsmanager_secret.wpml_site_key.id
  secret_string_wo         = var.wpml_site_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "zendesk_api_url" {
  name = "zendesk_api_url_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "zendesk_api_url" {
  secret_id                = aws_secretsmanager_secret.zendesk_api_url.id
  secret_string_wo         = var.zendesk_api_url
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "s3_uploads_bucket" {
  name = "s3_uploads_bucket_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "s3_uploads_bucket" {
  secret_id                = aws_secretsmanager_secret.s3_uploads_bucket.id
  secret_string_wo         = var.s3_uploads_bucket
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "s3_uploads_key" {
  name = "s3_uploads_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "s3_uploads_key" {
  secret_id                = aws_secretsmanager_secret.s3_uploads_key.id
  secret_string_wo         = var.s3_uploads_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "s3_uploads_secret" {
  name = "s3_uploads_secret_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "s3_uploads_secret" {
  secret_id                = aws_secretsmanager_secret.s3_uploads_secret.id
  secret_string_wo         = var.s3_uploads_secret
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "c3_aws_access_key_id" {
  name = "c3_aws_access_key_id_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "c3_aws_access_key_id" {
  secret_id                = aws_secretsmanager_secret.c3_aws_access_key_id.id
  secret_string_wo         = var.c3_aws_access_key_id
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "c3_aws_secret_access_key" {
  name = "c3_aws_secret_access_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "c3_aws_secret_access_key" {
  secret_id                = aws_secretsmanager_secret.c3_aws_secret_access_key.id
  secret_string_wo         = var.c3_aws_secret_access_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "jwt_auth_secret_key" {
  name = "jwt_auth_secret_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "jwt_auth_secret_key" {
  secret_id                = aws_secretsmanager_secret.jwt_auth_secret_key.id
  secret_string_wo         = var.jwt_auth_secret_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_auth_key" {
  name = "wordpress_auth_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_auth_key" {
  secret_id                = aws_secretsmanager_secret.wordpress_auth_key.id
  secret_string_wo         = var.wordpress_auth_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_secure_auth_key" {
  name = "wordpress_secure_auth_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_secure_auth_key" {
  secret_id                = aws_secretsmanager_secret.wordpress_secure_auth_key.id
  secret_string_wo         = var.wordpress_secure_auth_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_logged_in_key" {
  name = "wordpress_logged_in_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_logged_in_key" {
  secret_id                = aws_secretsmanager_secret.wordpress_logged_in_key.id
  secret_string_wo         = var.wordpress_logged_in_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_nonce_key" {
  name = "wordpress_nonce_key_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_nonce_key" {
  secret_id                = aws_secretsmanager_secret.wordpress_nonce_key.id
  secret_string_wo         = var.wordpress_nonce_key
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_auth_salt" {
  name = "wordpress_auth_salt_${random_string.random.result}"
}

resource "aws_secretsmanager_secret_version" "wordpress_auth_salt" {
  secret_id                = aws_secretsmanager_secret.wordpress_auth_salt.id
  secret_string_wo         = var.wordpress_auth_salt
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_secure_auth_salt" {
  name = "wordpress_secure_auth_salt_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_secure_auth_salt" {
  secret_id                = aws_secretsmanager_secret.wordpress_secure_auth_salt.id
  secret_string_wo         = var.wordpress_secure_auth_salt
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_logged_in_salt" {
  name = "wordpress_logged_in_salt_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_logged_in_salt" {
  secret_id                = aws_secretsmanager_secret.wordpress_logged_in_salt.id
  secret_string_wo         = var.wordpress_logged_in_salt
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}

resource "aws_secretsmanager_secret" "wordpress_nonce_salt" {
  name = "wordpress_nonce_salt_${random_string.random.result}"
  tags = var.core_tags
}

resource "aws_secretsmanager_secret_version" "wordpress_nonce_salt" {
  secret_id                = aws_secretsmanager_secret.wordpress_nonce_salt.id
  secret_string_wo         = var.wordpress_nonce_salt
  secret_string_wo_version = 1

  lifecycle {
    prevent_destroy = true
  }
}
