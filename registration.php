<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 1 - Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.6;
      margin: 20px;
      background-color: #f5f5f5;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"],
    input[type="file"],
    select,
    textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }

    .skills-group {
      margin-top: 5px;
    }

    .verification-code {
      background-color: #f0f0f0;
      padding: 10px;
      border-radius: 4px;
      margin-bottom: 10px;
      font-family: monospace;
      font-size: 18px;
      text-align: center;
      letter-spacing: 2px;
    }

    .buttons {
      margin-top: 20px;
      text-align: center;
    }

    input[type="submit"],
    input[type="reset"] {
      padding: 10px 20px;
      margin: 0 5px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
    }

    input[type="reset"] {
      background-color: #f44336;
      color: white;
    }

    .required {
      color: red;
    }

    .error {
      color: red;
      font-size: 12px;
      margin-top: 5px;
    }

    .success {
      color: green;
      font-size: 12px;
      margin-top: 5px;
    }

    .image-preview {
      max-width: 200px;
      max-height: 200px;
      margin-top: 10px;
      display: none;
    }

    .header-links {
      text-align: right;
      margin-bottom: 20px;
    }

    .header-links a {
      margin-left: 15px;
      text-decoration: none;
      color: #2196F3;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header-links">
      <a href="login.php">Login</a>
      <a href="registration.php">Register</a>
    </div>

    <h1>Lab 1 - Registration</h1>
    <form action="save.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
      <div class="form-group">
        <label for="first_name">First Name <span class="required">*</span></label>
        <input type="text" id="first_name" name="first_name" onblur="validateFirstName()">
        <div id="first_name_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="last_name">Last Name <span class="required">*</span></label>
        <input type="text" id="last_name" name="last_name" onblur="validateLastName()">
        <div id="last_name_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="address">Address <span class="required">*</span></label>
        <textarea id="address" name="address" rows="3" onblur="validateAddress()"></textarea>
        <div id="address_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="country">Country <span class="required">*</span></label>
        <select id="country" name="country" onchange="validateCountry()">
          <option value="">Select Country</option>
          <option value="USA">United States</option>
          <option value="UK">United Kingdom</option>
          <option value="Canada">Canada</option>
          <option value="Australia">Australia</option>
          <option value="Germany">Germany</option>
          <option value="France">France</option>
          <option value="Japan">Japan</option>
        </select>
        <div id="country_error" class="error"></div>
      </div>

      <div class="form-group">
        <label>Gender <span class="required">*</span></label>
        <div>
          <input type="radio" id="male" name="gender" value="Male" onchange="validateGender()">
          <label for="male" style="display: inline; font-weight: normal;">Male</label>

          <input type="radio" id="female" name="gender" value="Female" onchange="validateGender()">
          <label for="female" style="display: inline; font-weight: normal;">Female</label>
        </div>
        <div id="gender_error" class="error"></div>
      </div>

      <div class="form-group">
        <label>Skills <span class="required">*</span></label>
        <div class="skills-group">
          <input type="checkbox" id="php" name="skills[]" value="PHP" onchange="validateSkills()">
          <label for="php" style="display: inline; font-weight: normal;">PHP</label><br>

          <input type="checkbox" id="j2se" name="skills[]" value="J2SE" onchange="validateSkills()">
          <label for="j2se" style="display: inline; font-weight: normal;">J2SE</label><br>

          <input type="checkbox" id="mysql" name="skills[]" value="MySQL" onchange="validateSkills()">
          <label for="mysql" style="display: inline; font-weight: normal;">MySQL</label><br>

          <input type="checkbox" id="postgresql" name="skills[]" value="PostgreSQL" onchange="validateSkills()">
          <label for="postgresql" style="display: inline; font-weight: normal;">PostgreSQL</label>
        </div>
        <div id="skills_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input type="text" id="username" name="username" onblur="validateUsername()">
        <div id="username_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="password">Password <span class="required">*</span></label>
        <input type="password" id="password" name="password" onblur="validatePassword()">
        <div id="password_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
        <input type="password" id="confirm_password" name="confirm_password" onblur="validateConfirmPassword()">
        <div id="confirm_password_error" class="error"></div>
      </div>

      <div class="form-group">
        <label for="department">Department</label>
        <input type="text" id="department" name="department" value="OpenSource" readonly>
      </div>

      <div class="form-group">
        <label for="image">Profile Image</label>
        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
        <div id="image_error" class="error"></div>
        <img id="image_preview" class="image-preview" src="#" alt="Image Preview">
      </div>

      <div class="form-group">
        <div class="verification-code">Sbf8S3a</div>
        <label for="verification_code">Please insert the code in the below box <span class="required">*</span></label>
        <input type="text" id="verification_code" name="verification_code" onblur="validateVerificationCode()">
        <div id="verification_code_error" class="error"></div>
      </div>

      <div class="buttons">
        <input type="submit" value="Submit">
        <input type="reset" value="Reset" onclick="clearErrors()">
      </div>
    </form>
  </div>

  <script>
    // Validation functions (same as before)
    function validateFirstName() {
      const firstName = document.getElementById('first_name').value.trim();
      const errorElement = document.getElementById('first_name_error');

      if (firstName === '') {
        errorElement.textContent = 'First name is required';
        return false;
      } else if (!/^[a-zA-Z\s]{2,50}$/.test(firstName)) {
        errorElement.textContent = 'First name should contain only letters (2-50 characters)';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateLastName() {
      const lastName = document.getElementById('last_name').value.trim();
      const errorElement = document.getElementById('last_name_error');

      if (lastName === '') {
        errorElement.textContent = 'Last name is required';
        return false;
      } else if (!/^[a-zA-Z\s]{2,50}$/.test(lastName)) {
        errorElement.textContent = 'Last name should contain only letters (2-50 characters)';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateAddress() {
      const address = document.getElementById('address').value.trim();
      const errorElement = document.getElementById('address_error');

      if (address === '') {
        errorElement.textContent = 'Address is required';
        return false;
      } else if (address.length < 10) {
        errorElement.textContent = 'Address should be at least 10 characters long';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateCountry() {
      const country = document.getElementById('country').value;
      const errorElement = document.getElementById('country_error');

      if (country === '') {
        errorElement.textContent = 'Please select a country';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateGender() {
      const gender = document.querySelector('input[name="gender"]:checked');
      const errorElement = document.getElementById('gender_error');

      if (!gender) {
        errorElement.textContent = 'Please select a gender';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateSkills() {
      const skills = document.querySelectorAll('input[name="skills[]"]:checked');
      const errorElement = document.getElementById('skills_error');

      if (skills.length === 0) {
        errorElement.textContent = 'Please select at least one skill';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateUsername() {
      const username = document.getElementById('username').value.trim();
      const errorElement = document.getElementById('username_error');

      if (username === '') {
        errorElement.textContent = 'Username is required';
        return false;
      } else if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
        errorElement.textContent = 'Username should be 3-20 characters (letters, numbers, underscore only)';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validatePassword() {
      const password = document.getElementById('password').value;
      const errorElement = document.getElementById('password_error');

      if (password === '') {
        errorElement.textContent = 'Password is required';
        return false;
      } else if (password.length < 6) {
        errorElement.textContent = 'Password should be at least 6 characters long';
        return false;
      } else if (!/[A-Z]/.test(password)) {
        errorElement.textContent = 'Password should contain at least one uppercase letter';
        return false;
      } else if (!/[0-9]/.test(password)) {
        errorElement.textContent = 'Password should contain at least one number';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateConfirmPassword() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const errorElement = document.getElementById('confirm_password_error');

      if (confirmPassword === '') {
        errorElement.textContent = 'Please confirm your password';
        return false;
      } else if (password !== confirmPassword) {
        errorElement.textContent = 'Passwords do not match';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function validateVerificationCode() {
      const code = document.getElementById('verification_code').value.trim();
      const errorElement = document.getElementById('verification_code_error');

      if (code === '') {
        errorElement.textContent = 'Verification code is required';
        return false;
      } else if (code !== 'Sbf8S3a') {
        errorElement.textContent = 'Verification code is incorrect';
        return false;
      } else {
        errorElement.textContent = '';
        return true;
      }
    }

    function previewImage(input) {
      const preview = document.getElementById('image_preview');
      const errorElement = document.getElementById('image_error');

      if (input.files && input.files[0]) {
        const file = input.files[0];
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxSize = 2 * 1024 * 1024; // 2MB

        if (!allowedTypes.includes(file.type)) {
          errorElement.textContent = 'Please select a valid image file (JPEG, PNG, GIF)';
          input.value = '';
          preview.style.display = 'none';
          return;
        }

        if (file.size > maxSize) {
          errorElement.textContent = 'Image size should be less than 2MB';
          input.value = '';
          preview.style.display = 'none';
          return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
          errorElement.textContent = '';
        }

        reader.readAsDataURL(input.files[0]);
      } else {
        preview.style.display = 'none';
      }
    }

    function validateForm() {
      const validations = [
        validateFirstName(),
        validateLastName(),
        validateAddress(),
        validateCountry(),
        validateGender(),
        validateSkills(),
        validateUsername(),
        validatePassword(),
        validateConfirmPassword(),
        validateVerificationCode()
      ];

      return validations.every(validation => validation === true);
    }

    function clearErrors() {
      const errorElements = document.querySelectorAll('.error');
      errorElements.forEach(element => {
        element.textContent = '';
      });
      document.getElementById('image_preview').style.display = 'none';
    }
  </script>
</body>

</html>