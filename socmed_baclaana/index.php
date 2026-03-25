<?php include'views/header.php'; ?>
        <div class="input-form">
            <p class="title">SIGNUP</p>
            <form action="models/signup_account.php" method="POST">
                <label for="email">Email</label>
                   <input type="email" id="email" name="email" placeholder="Enter Email"><!-- comment -->
                <label for="firstname">Firstname</label>
                   <input type="text" id="firstname" name="firstname" placeholder="Firstname">
                <label for="lastname">Lastname</label>
                   <input type="text" id="lastname" name="lastname" placeholder="Lastname">   
                 <label for="email">Password</label>
                   <input type="password" id="password" name="password" placeholder="Password">   
                <label for="email">Confirm Password</label>
                   <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password">    
                   <input type="submit" value ="Signup">
            </form>
        </div>
<?php include'views/footer.php';