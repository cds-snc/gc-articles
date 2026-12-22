# Apache sidecar deployment

Making changes to any files in this directory and merging to main through a PR will trigger a new Apache container
build and push to ECR (both Staging and Production).

In order to deploy the new container, you will need to create a separate PR updating the Apache entry in the
`infrastructure/environments.yml` file.

## Steps to deploy

**NOTE**: You can only deploy to one environment at a time. So during Step 2, ensure you're only updating either the
Production or the Staging version.

### 1. Prepare container(s)
- Make changes to any files in `wordpress/docker/apache/`
- Bump version in `wordpress/docker/apache/VERSION`
- Create PR
- Merge PR (New container is pushed to ECR with tag from VERSION file)
### 2. Deploy container(s)
- Bump version(s) in `infrastructure/environments.yml`
- Create and merge a PR with that change
  - A `staging` bump is deployed to Staging on merge
  - A `production` bump is deployed once it is part of a release: merge the Release PR, then run the
    `Deploy PRODUCTION` workflow with that version