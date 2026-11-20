<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>SD Purba Adhi Suta - Membangun Tunas Bangsa Berkarakter</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Free HTML Templates" name="keywords" />
    <meta content="Free HTML Templates" name="description" />

    <!-- Favicon -->
    <link href="img/Logo SD PAS.png" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Font Awesome -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body>
    <!-- Login Admin Start -->
    <div class="container-fluid py-5" style="min-height: 90vh">
      <div class="container py-5">
        <div
          class="row justify-content-center align-items-center"
          style="min-height: 70vh"
        >
          <div class="col-lg-5 col-md-8">
            <div class="card border-0 shadow-lg rounded-lg">
              <div
                class="card-header bg-primary text-center text-white py-4 rounded-top"
              >
                <h3 class="m-0">Login Admin</h3>
                <p class="mb-0 text-light small">SD Purba Adhi Suta</p>
              </div>
              <div class="card-body bg-light p-4">
                <form action="php/login_proses.php" method="POST">
                  <div class="form-group mb-3">
                    <label for="username" class="form-label font-weight-bold"
                      >Username</label
                    >
                    <input
                      type="text"
                      id="username"
                      name="username"
                      class="form-control p-3"
                      placeholder="Masukkan username"
                      required
                    />
                  </div>
                  <div class="form-group mb-3">
                    <label for="password" class="form-label font-weight-bold"
                      >Password</label
                    >
                    <input
                      type="password"
                      id="password"
                      name="password"
                      class="form-control p-3"
                      placeholder="Masukkan password"
                      required
                    />
                  </div>
                  <button
                    type="submit"
                    class="btn btn-primary w-100 py-2 font-weight-semi-bold"
                  >
                    Masuk Sekarang
                  </button>
                </form>
              </div>
              <div
                class="card-footer bg-dark text-center text-white small py-3 rounded-bottom"
              >
                <p class="m-0">&copy; 2025 SD Purba Adhi Suta | Admin Panel</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Login Admin End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"
      ><i class="fa fa-angle-double-up"></i
    ></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
  </body>
</html>
