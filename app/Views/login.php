<?= $this->extend('app') ?>

<?= $this->section('title') ?>
Login
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="<?= BASEURLKU?>" class="text-nowrap logo-img text-center d-block py-3 w-100">
                    E-RAPORT
                </a>
                <form>
                  <div class="mb-3">
                    <label for="exampleInputUsername1" class="form-label">Username</label>
                    <input type="username" class="form-control" id="exampleInputUsername1" aria-describedby="UsernameHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1">
                  </div>
                  <a href="#" onclick="login()" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Sign In</a>
                </form>
                <div id="message" style="display:none; text-align:center; margin-top:10px;">
                  <div class="alert" role="alert"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
<script>
    function login(){
        const username = document.getElementById('exampleInputUsername1').value;
        const password = document.getElementById('exampleInputPassword1').value;
        if(username === '' || password === ''){
            const messageDiv = document.getElementById('message');
            const alertDiv = messageDiv.querySelector('.alert');
            alertDiv.className = 'alert alert-danger';
            alertDiv.innerText = 'Username dan password harus diisi!';
            messageDiv.style.display = 'block';
            setTimeout(() => {
              messageDiv.style.display = 'none';
            }, 2000);
            return;
        }
        const btn = event.target;
        btn.innerText = 'Loading...';
        btn.classList.add('disabled');
        setTimeout(() => {
          btn.innerText = 'Sign In';
          btn.classList.remove('disabled');
        }, 1500);
        $.ajax({
            url: '<?= BASEURLKU ?>login',
            type: 'POST',
            data: {
                username: username,
                password: password
            },
            success: function(response){
              const messageDiv = document.getElementById('message');
              const alertDiv = messageDiv.querySelector('.alert');
              alertDiv.className = 'alert alert-success';
              alertDiv.innerText = response.message;
              messageDiv.style.display = 'block';
              setTimeout(() => {
                window.location.href = '/dashboard';
              }, 2000);
            },
            error: function(xhr){
                const messageDiv = document.getElementById('message');
                const alertDiv = messageDiv.querySelector('.alert');
                if(xhr.status === 401){
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerText = xhr.responseJSON.message;
                } else {
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerText = xhr.responseJSON.message;
                }
                messageDiv.style.display = 'block';
                setTimeout(() => {
                  messageDiv.style.display = 'none';
                }, 2000);
            }
        });
    }
</script>
<?= $this->endSection() ?>