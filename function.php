<?php 

    function loginUser() {
        global $conn;

        if (isset($_POST['btn_login'])) {
            $email    = $_POST['email'];
            $password = $_POST['password'];

            if (!empty($email) && !empty($password)) {
                // Fetch the user record by email
                $stmt = $conn->prepare("SELECT * FROM `users` WHERE `email` = ? LIMIT 1");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    $user = $result->fetch_assoc();

                    // Verify the encrypted password
                    if (password_verify($password, $user['password'])) {
                        // Set up session variables
                        $_SESSION['user_id']   = $user['id'];
                        $_SESSION['name']  = $user['name'];

                        echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "Welcome Back!",
                                    text: "Login successful.",
                                    icon: "success",
                                    button: "Let\'s go!",
                                }).then(function() {
                                    window.location = "dashboard.php"; // Redirect to your home/dashboard
                                });
                            });
                        </script>
                        ';
                    } else {
                        echo '<script>$(document).ready(function(){ swal("Error", "Incorrect password!", "error"); });</script>';
                    }
                } else {
                    echo '<script>$(document).ready(function(){ swal("Error", "No account found with that email!", "error"); });</script>';
                }
                $stmt->close();
            }
        }
    }

    // Call the function
    loginUser();

    // Include your database conn here
    // include 'config.php';

    function registerUser() {
        global $conn; 

        if (isset($_POST['btn_register'])) {
            $name = $_POST['name'];
            $email    = $_POST['email'];
            $password = $_POST['password'];

            if (!empty($name) && !empty($email) && !empty($password)) {
                // Hash the password for security
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // Direct SQL string matching your original pattern
                $sql = "INSERT INTO `users` (`name`, `email`, `password`) 
                        VALUES ('$name', '$email', '$hashedPassword')";
                
                $rs = $conn->query($sql);
                
                if ($rs) {
                    echo '
                    <script>
                        $(document).ready(function(){
                            swal({
                                title: "Registration Successful!",
                                text: "You can now log in.",
                                icon: "success",
                                button: "Perfect!",
                            }).then(function() {
                                window.location = "dashboard.php";
                            });
                        });
                    </script>
                    ';
                } else {
                    echo '<script>$(document).ready(function(){ swal("Error", "Registration failed.", "error"); });</script>';
                }
            }
        }
    }
?>