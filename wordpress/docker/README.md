# WordPress Docker
Creates the Docker image used to run WordPress locally and in the AWS Elastic Container Service (ECS) Fargate cluster.

## Self-signed certificates
In AWS, the requests between the Application Load Balancer (ALB) and the Apache sidecar container are encrypted using a self-signed certificate.  The certificate and key are stored in AWS Secrets Manager (`apache_cert_*` and `apache_key_*`) and passed to the Apache container as the `APACHE_CERT` and `APACHE_KEY` ECS task secrets.  On startup, the container's entrypoint writes them to disk for Apache to use, so they are never baked into the image.

To rotate the certificate, generate a new one and update both secret values in the AWS console, then force a new ECS deployment:

```sh
openssl req -x509 -nodes \
    -days 365 \
    -newkey ec \
    -pkeyopt ec_paramgen_curve:secp384r1 \
    -keyout self-signed.key \
    -out self-signed.crt
```
