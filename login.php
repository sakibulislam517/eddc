<?php
require "main.php";
if($db->is_login()){
    $db->redirect(domain.'dashboard');
}
$ar = $db->getAll('settings',' and id = 1');

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $ar['name'];?> | Login</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap" rel="stylesheet">

  <link rel="shortcut icon" href="<?php echo domain;?>image/logo/<?php echo $ar['fab'];?>" type="image/x-icon">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(135deg, rgb(3 87 44 / 65%), rgb(9 121 53 / 82%));
      /*background-size: cover;*/
      background-position: center;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.97);
      border-radius: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      padding: 40px 35px;
      width: 100%;
      max-width: 440px;
      position: relative;
      animation: fadeIn 0.8s ease-in-out;
    }

    .login-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .login-header img {
      height: 65px;
      margin-bottom: 10px;
    }

    .login-header h3 {
      color: #03572c;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .input-group-text {
      background-color: #f8f9fa;
      border: 1px solid #ced4da;
      border-radius: 5px 0 0 5px;
      color: #03572c;
    }

    .form-control {
      border: 1px solid #ced4da;
      border-radius: 0 5px 5px 0;
      padding: 12px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #0b9444;
      box-shadow: 0 0 0 0.25rem rgba(11, 148, 68, 0.25);
    }

    .btn-success {
      background-color: #0b9444;
      border: none;
      padding: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      border-radius: 8px;
    }

    .btn-success:hover {
      background-color: #076a32;
      transform: translateY(-2px);
    }

    .forgot-password {
      color: #0b9444;
      text-decoration: none;
      font-size: 14px;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    .form-check-label {
      color: #555;
      font-size: 14px;
    }

    .footer-text {
      margin-top: 25px;
      text-align: center;
      font-size: 13px;
      color: #666;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <div class="login-card">
    <div class="login-header">
      <img src="<?php echo domain;?>image/logo/<?php echo $ar['logo'];?>" alt="<?php echo $ar['name'];?>">
      <h3><?php echo $ar['name'];?></h3>
    </div>

    <?php
      if(isset($_SESSION['msg'])){
          echo $_SESSION['msg'];
          unset($_SESSION['msg']);
      }
    ?>

    <form method="post" style="position:relative;">
      <div class="loading_bar" style="display:none;position: absolute;z-index: 5555;left: calc(50% - 20px);">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
      </div>
      
      <div style="max-height:350px;overflow:auto">
          <?php 
          if(isset($_GET['n'])){
              $db->dd($_SERVER);
          }
          ?>
      </div>
      <div class="alert alert-danger alert-dismissible fade show alert-custom text-center" role="alert" style="display:none">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Login Failed!</strong> Invalid username or password. Please try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-user"></i></span>
          <input type="text" class="form-control" name="user_name" placeholder="User ID" required />
        </div>
      </div>
 
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-lock"></i></span>
          <input type="password" class="form-control" name="password" placeholder="Password" required />
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
          <input type="checkbox" class="form-check-input" id="rememberMe" />
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <a href="" class="forgot-password">Forgot Password?</a>
      </div>

      <button type="button" name="btn" class="btn btn-success w-100 login_btn">
        <i class="fa fa-unlock-alt me-2"></i> Login
      </button>
    </form>

    <p class="footer-text mb-0 mt-3">© <?php echo date("Y"); ?> <?php echo $ar['name'];?> | All Rights Reserved</p>
  </div>
    <script>
        $('.login_btn').click(function(){
            $('.login_btn').prop('disabled',true)
            $('.loading_bar').show()
            user = $('[name="user_name"]').val()
            pass = $('[name="password"]').val()
            $.post('<?php echo domain;?>data.php?t=login&h=1',{btn:'1',user_name:user,password:pass},function(data){
                $('.login_btn').prop('disabled',true)
                $('.loading_bar').hide()
                json = JSON.parse(data)
                if(json.status == 1){
                    <?php 
                    if(isset($_SESSION['ref'])){?>
                        window.location = '<?php echo $_SESSION['ref'];?>'; 
                    <?php }else{ ?>
                    window.location = '<?php echo domain;?>'+json.url; 
                    <?php
                    }
                    if (isset($_SESSION['ref'])) {
                        unset($_SESSION['ref']);
                    }
                    ?>

                }else{
                    $('.alert').show()
                    $('.login_btn').prop('disabled',false)
                }
            })
        })
        $('input').on('keypress', function(event) {
            if (event.which === 13) { // 13 = Enter key
                event.preventDefault(); // optional, stops form submission
                $('.login_btn').click(); // trigger button click
            }
        });
    </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
