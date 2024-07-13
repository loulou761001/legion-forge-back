# Legion Forge API

This is the official repository for the Legion Forge API. This project is built using PHP 8.2, Symfony, and Composer.
Follow the steps below to set up and run the API on your local machine.

## Prerequisites

Make sure you have the following installed on your machine:

- PHP 8.2
- Symfony CLI
- Composer
- Apache
- openSSL

## Installation

Follow these steps to set up the project:

### 1. Clone the Project

Clone this repository to your local machine.

### 2. Install Dependencies

Navigate to the root of the project and run the following command to install all necessary dependencies:

```bash
composer install
```

### 3. Create your environment file

Create your .env file from the example given, and complete it with your data.

### 4. Generate JWT Keypair

Run the following command to generate the JWT keypair needed for authentication:

```bash
php bin/console lexik:jwt:generate-keypair
```

### 5. Run the fixtures

Run the following command to get the data fixtures into your database :

```bash
php bin/console doctrine:fixtures:load
```

### 6. Start the project

Finally, start the Symfony server with the following command:

```bash
symfony server:start
```

#### Contributing

Feel free to fork this repository and make pull requests. For major changes, please open an issue first to discuss what
you would like to change.