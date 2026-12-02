Cypress.Commands.add('testSetup', ({ theme = 'cds-default' } = {}) => {
  const options = { failOnNonZeroExit: false }

  cy.exec('wp-env run tests-cli wp db import "test_run_dump.sql"', options).then((result) => {
    cy.log(result.code);
    cy.log(result.stdout);

    cy.exec(`wp-env run tests-cli wp theme activate --context=cli ${theme}`, options)

    if(result.code === 0) {
      return;
    }

    cy.exec('npm run wp-env:clean', options);
    cy.exec('wp-env run tests-cli wp option delete list_values', options);
    cy.exec('wp-env run tests-cli wp option set list_values --format=json < ./cypress/fixtures/notify-list-data.json', options)
    cy.exec('wp-env run tests-cli wp plugin activate --context=cli sitepress-multilingual-cms cds-base two-factor;', options)
    cy.exec('wp-env run tests-cli wp plugin activate --context=cli s3-uploads disable-user-login;', options) // wps-hide-login
    cy.exec('wp-env run tests-cli wp plugin activate --context=cli wp-rest-api-v2-menus;', options)
    cy.exec('wp-env run tests-cli wp rewrite structure \'/%postname%/\';')
    cy.exec('wp-env run tests-cli wp db export "test_run_dump.sql"', options)
  });
});