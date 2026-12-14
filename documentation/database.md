# Portal Box Database

### Note on Conventions

In some shell commands you may need to provide values left up to you. These values are denoted using the semi-standard shell variable syntax e.g. ${NAME_OF_DATA}

## Dependencies

- A MySQL or compatible (MariaDB) database
- A database user with CREATE, DROP, INSERT, SELECT privileges (See Note)

[Note] Some hosting setups will only provide a single database user account with ALL permissions on a single schema. This is sufficient. However some providers restrict the CALL privilege. If you are in this situation you can still use your hosting but you will need to be using ESP32 based Portalboxes (Rev 5) as they no longer use the deprecated interface dependant upon the CALL privilege.

## Installing

The `schema` directory contains a script which drops the data form a specified database and creates the table structure (schema) of the current up to date database. The `migration` directory contains scripts that will modify an existing Portal Box database updating the schema from one version to the next.

[WARNING] Using the script in `schema` will cause the loss of data if used on an existing Portal Box database by design. It is to be used with new databases and as a last resort recovery option only.

To set up a new database, clone this repository somewhere accessible from the command line, with the mysql cli available and able to connect to the database; then issue:

```sh
cd ${PATH_TO_PROJECT}
mysql -h ${YOUR_MYSQL_SERVER_HOSTNAME} -u ${YOUR_MYSQL_USERNAME} -p ${YOUR_MYSQL_DATABASE_NAME} < database/schema.sql
```

Enter your database password when prompted and your database should be created in a few moments. You will need to add at least an administrative user to get started with the Management Portal.

```mysql
INSERT INTO users(name, email, role_id, is_active) VALUES(${YOUR_NAME}, ${YOUR_EMAIL_ADDRESS}, 3, true);
```

## Updating

From time to time we release enhancements that require database changes. When this happens we try to say as much in the release notes. We also provide a migration script to allow you to update your existing database to the latest schema. To update from one schema to the next e.g. 2.0.0 to 2.1.0 enter:

```sh
cd ${PATH_TO_PROJECT}
mysql -h ${YOUR_MYSQL_SERVER_HOSTNAME} -u ${YOUR_MYSQL_USERNAME} -p ${YOUR_MYSQL_DATABASE_NAME} < database/migration/2.1.0.sql
```

at the command line and enter your database user's password when prompted.
