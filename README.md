# Social Security Number Verifying Tool

## First Steps
1) I've created a Laravel Project with the Command `composer create laravel/laravel "Name_Of_The_Project"`.
2) After that I've added Livewire to the Project with the Command `composer require livewire/livewire`.
3) After I did that, I verified the version of Livewire and Laravel with the Commands `composer info livewire/livewire` and `php artisan --version`,
this is important to verify if my Project fits the criteria.
4) After that I watched some Laravel and Livewire Videos on Youtube.
5) In a program that I made in a tutorial I tested various things important for the project.

## Beginning
1) I've created a Livewire component with the command `php artisan make:livewire Name der Component`.
2) In the file "welcome.blade.php" between the `<body></body>` tags I've added this line of code `<livewire: Name_Of_The_Component/>`.
3) Addionally I've added a Tailwindscript to the same file.
4) I've created a Form and added 2 inputs to it.
5) With `wire:model.live` are the "Tool.php" and "tool.blade.php" Files connected with each other and when a "Rule" is broken, it will be displayed live. 
6) I've added `@error` to display error messages.
7) I've added a button to the form to add the social security number to the databank later.
8) I've created 2 variables called "Birthday" and "Social_Securtiy_Number".
9) I've added Rules to fit the requirements set by the criteria and added a custom message.

## connecting Database to the Project
1) In the file ".env" all "#" that are before a "DB_" were removed and and changed the line `DB_Database=laravel` with the name of my database.
2) I've used "Heidi SQL (MySQL)" for my database and with the command `CREATE DATABASE Name_of_the_Database` I've created the database.
3) With the command `php artisan migrate` I've added the existing migrations to the database.

## "Prüfziffer - Validierung" or validating check digit
1) I've researched about the specifics of this system and found a wikipedia article about it.
[Social Security Number](https://de.wikipedia.org/wiki/Sozialversicherungsnummer)
2) Then I've made a function called `Add_Social_Security_Number`
3) In the Form I added a `wire:submit="Name_Of_The_Function"` to submit the data.
4) I've added a `$this->validate();` to validate.
5) I've added a `$this->reset(['Social_Security_Number', 'Birthday']);` to empty the input fields in html.
6) I've added a `@if` and a `@elseif` that contain a `session()` to display the answer of an validation.
7) The Function to emit that signal is called `Display_Validation` and I created a boolean variable called `$valid`;
8) I've made a function that does the modulo 11 procedure.
9) I've made a function that does the Birthday comparision between the birthday and the social security number.
10) Now I just added a if to check for each of them.

## QR-Code
1) I installed a php qr-code package with the command `composer require simplesoftwareio/simple-qrcode`.
2) I changed the `timezone` from `UTC` to `Europe/Vienna` in the file config/app.php to get accurate timestamps.
3) I added the function `generate_qr_code` and this is what it does:
    - creates a string called `valid_string` and gives it the value `successfull` or `unsuccessful` depending on if the variable `valid` is `true` or `false`.
    - creates a string called `qrCode` combining Social Security Number, Birthday, Validation Timestamp and Validation Result.
    - creates a QR Code with the data of `qrCode` and with the size of 300
    - displays the QR Code in `tool.blade.php`
4) Made it so that the QR Code is shown in a new Tab
5) Made it so that the content of the QR Code is stored in a database.

## Tables
1) I made it so that the user can see the fields that are stored in the database in form of a table on the website.
2) In each table I made a button to that displays the qr code again.
