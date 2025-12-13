<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <title>Lily Luxury - Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2c5aa0;
            margin-bottom: 10px;
            font-size: 28px;
            text-align: center;
            font-weight: 700;
            font-family: cursive;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
            text-align: center;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .input-field {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .input-field:focus {
            outline: none;
            border-color: #2c5aa0;
            box-shadow: 0 0 0 2px rgba(44, 90, 160, 0.2);
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .radio-group label {
            display: flex;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
            color: #555;
        }

        .radio-group input[type="radio"] {
            margin-right: 8px;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #2c5aa0;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #1e3d6f;
        }

        a {
            text-decoration: none;
            color: #2c5aa0;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            background-color: #eee;
            margin: 25px 0;
        }

        .form-footer {
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .input-error {
            border-color: #dc3545 !important;
        }

        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        input[type="radio"] {
            accent-color: #2c5aa0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lily Luxury</h1>
        <p class="subtitle">Create your account as Tenant or Landlord</p>
        
        <form id="registerForm" action="register_account.php" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="section">
                        <div class="section-title">First Name</div>
                        <input type="text" class="input-field" name="firstname" placeholder="Enter your first name" required>
                        <div class="error-message" id="firstname-error"></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="section">
                        <div class="section-title">Last Name</div>
                        <input type="text" class="input-field" name="lastname" placeholder="Enter your last name" required>
                        <div class="error-message" id="lastname-error"></div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Email Address</div>
                <input type="email" class="input-field" name="email" placeholder="Enter your email" required>
                <div class="error-message" id="email-error"></div>
            </div>
                        
            <div class="section">
                <div class="section-title">Password</div>
                <input type="password" name="password" class="input-field" placeholder="Create a password">
                <div class="error-message" id="password-error">Password must be at least 6 characters long</div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="section">
                        <div class="section-title">Age</div>
                        <input type="number" class="input-field" name="age" placeholder="Enter your age" min="18" max="100" required>
                        <div class="error-message" id="age-error">Must be 18 or older</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="section">
                        <div class="section-title">Phone Number</div>
                        <input type="tel" class="input-field" name="number" placeholder="Enter your phone number" required>
                        <div class="error-message" id="phone-error"></div>
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Address</div>
                <input type="text" class="input-field" name="address" placeholder="Enter your address" required>
                <div class="error-message" id="address-error"></div>
            </div>

            <div class="section">
                <div class="section-title">Register As</div>
                <div class="radio-group">
                    <label><input type="radio" name="user_type" value="tenant" required> Tenant</label>
                    <label><input type="radio" name="user_type" value="landlord"> Landlord</label>
                </div>
            </div>
            
            <button class="btn" type="submit" name="create">Create Account</button>
        </form>

        <div class="divider"></div>
        <p class="form-footer">Already have an account? <a href="tenant_login.php">Login here</a></p>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#registerForm').on('submit', function(e) {
                let isValid = true;
                
                $('.input-field').removeClass('input-error');
                $('.error-message').hide();
                
                const firstName = $('input[name="firstname"]').val().trim();
                if (!firstName) {
                    $('#firstname-error').text('First name is required').show();
                    $('input[name="firstname"]').addClass('input-error');
                    isValid = false;
                }
                
                const lastName = $('input[name="lastname"]').val().trim();
                if (!lastName) {
                    $('#lastname-error').text('Last name is required').show();
                    $('input[name="lastname"]').addClass('input-error');
                    isValid = false;
                }
                
                const email = $('input[name="email"]').val().trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!email) {
                    $('#email-error').text('Email is required').show();
                    $('input[name="email"]').addClass('input-error');
                    isValid = false;
                } else if (!emailRegex.test(email)) {
                    $('#email-error').text('Please enter a valid email address').show();
                    $('input[name="email"]').addClass('input-error');
                    isValid = false;
                }
                
                const password = $('input[name="password"]').val();
                if (password.length < 0) {
                    $('#password-error').show();
                    $('input[name="password"]').addClass('input-error');
                    isValid = false;
                }
                
                const age = parseInt($('input[name="age"]').val());
                if (age < 18 || age > 100) {
                    $('#age-error').show();
                    $('input[name="age"]').addClass('input-error');
                    isValid = false;
                }
                
                const phone = $('input[name="phone"]').val().trim();
                const phoneRegex = /^[\+]?[0-9\s\-\(\)]+$/;
                if (!phone) {
                    $('#phone-error').text('Phone number is required').show();
                    $('input[name="number"]').addClass('input-error');
                    isValid = false;
                } else if (!phoneRegex.test(phone)) {
                    $('#phone-error').text('Please enter a valid phone number').show();
                    $('input[name="number"]').addClass('input-error');
                    isValid = false;
                }
                
                const address = $('input[name="address"]').val().trim();
                if (!address) {
                    $('#address-error').text('Address is required').show();
                    $('input[name="address"]').addClass('input-error');
                    isValid = false;
                }
                
                const userType = $('input[name="user_type"]:checked').val();
                if (!userType) {
                    isValid = false;
                    alert('Please select whether you are a Tenant or Landlord');
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            $('input').on('input', function() {
                $(this).removeClass('input-error');
                $(this).next('.error-message').hide();
            });
        });
    </script>
</body>
</html>