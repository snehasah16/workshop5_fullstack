<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $skills = implode('|', $skillsArray);
    $data = $name . "," . $email . "," . $skills . PHP_EOL;

    if (!file_put_contents('students.txt', $data, FILE_APPEND)) {
        throw new Exception("Failed to save student data");
    }
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== 0) {
        throw new Exception("File upload error");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedTypes)) {
        throw new Exception("Invalid file type");
    }

    $newName = 'portfolio_' . time() . '.' . $ext;
    $destination = 'uploads/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Failed to move uploaded file");
    }

    return $newName;
}
