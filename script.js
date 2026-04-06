// script.js

// Wait for the DOM to load before executing the script
document.addEventListener('DOMContentLoaded', function () {

  // Get the form element and handle the submit event
  const signupForm = document.getElementById('signupForm');

  signupForm.addEventListener('submit', function(event) {
      event.preventDefault();  // Prevent form from submitting normally

      // Get user input values
      const username = document.getElementById('username').value;
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      const phone = document.getElementById('phone').value;
      const address = document.getElementById('address').value;

      // Validate form data
      if (!username || !email || !password || !phone || !address) {
          alert('Please fill in all fields!');
          return;
      }

      if (!validateEmail(email)) {
          alert('Please enter a valid email address!');
          return;
      }

      // Store the user data in localStorage
      const userData = {
          username: username,
          email: email,
          password: password, // Note: In a real app, you would hash the password
          phone: phone,
          address: address
      };

      // Save to localStorage
      localStorage.setItem('user', JSON.stringify(userData));

      alert('Sign Up Successful!');

      // Optionally, redirect to another page or reset form
      // window.location.href = 'login.html'; // Redirect to login page
      signupForm.reset(); // Reset the form fields
  });

  // Email validation function
  function validateEmail(email) {
      const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
      return regex.test(email);
  }
});
