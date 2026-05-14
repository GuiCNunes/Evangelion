<?php 
function drawLogin() { 
?>
<main class="login-main">
   <div class="card wide">
     <header>
       <span>welcome back</span>
       <h1>log in</h1>
     </header>
     <div class="content">
       <form method="post" action="#">
         <div class="form">
           <label for="email">Email</label>
           <input
             type="email"
             id="email"
             name="email"
             placeholder="your@email.com"
             autocomplete="email"
             required
           />
         </div>
         <div class="form">
           <label for="password">Password</label>
           <input
             type="password"
             id="password"
             name="password"
             placeholder="••••••••"
             autocomplete="current-password"
             required
           />
           <div class="form forgot">
             <a href="#">Forgot password?</a>
           </div>
         </div>
         <button type="submit" class="btn primary login">Log In</button>
       </form>
     </div>
     <footer>
       <p>Don't have an account? <a href="#">Join Now</a></p>
     </footer>
   </div>
 </main>
<?php } ?>
