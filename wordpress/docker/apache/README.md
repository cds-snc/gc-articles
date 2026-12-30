# Apache sidecar deployment

Apache is deployed the same way as the rest of GC Articles. There is no version to bump.

1. Make changes to the files in `wordpress/docker/apache/` and merge them to `main` through a PR.
2. A new container is built and pushed to ECR (both Staging and Production), tagged `sha-<commit>`, and deployed to Staging.
3. Merge the Release PR to deploy it to Production.

See [Deployments](../../../README.md#deployments) for details.
