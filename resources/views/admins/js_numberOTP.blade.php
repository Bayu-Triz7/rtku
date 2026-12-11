<html>
<head>
    <title>Laravel Phone Number Authentication using Firebase - ItSolutionStuff.com</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

<div class="container">
    <h1>Laravel Phone Number Authentication using Firebase - ItSolutionStuff.com</h1>
    <div class="alert alert-danger" id="error" style="display: none;"></div>
    <div class="card">
      <div class="card-header">
        Enter Phone Number
      </div>
      <div class="card-body">
        <div class="alert alert-success" id="sentSuccess" style="display: none;"></div>
        <form>
            <label>Phone Number:</label>
            <input type="text" id="number" class="form-control" placeholder="+91********">
            <div id="recaptcha-container"></div>
            <button type="button" class="btn btn-success" onclick="phoneSendAuth();">SendCode</button>
        </form>
      </div>
    </div>

    <div class="card" style="margin-top: 10px">
      <div class="card-header">
        Enter Verification code
      </div>
      <div class="card-body">
        <div class="alert alert-success" id="successRegsiter" style="display: none;"></div>
        <form>
            <input type="text" id="verificationCode" class="form-control" placeholder="Enter verification code">
            <button type="button" class="btn btn-success" onclick="codeverify();">Verify code</button>
        </form>
      </div>
    </div>
</div>
<script src="https://www.gstatic.com/firebasejs/6.0.2/firebase.js"></script>
<script>
    var firebaseConfig = {
        // apiKey: "AIzaSyD8_wy8rO8UVA015v2eZ2KxE4WKqfdD658",
        // authDomain: "rt-ku-f3c1d.firebaseapp.com",
        // projectId: "rt-ku-f3c1d",
        // storageBucket: "rt-ku-f3c1d.appspot.com",
        // messagingSenderId: "46819819910",
        // appId: "1:46819819910:web:01eb5e9d52e07494dd2c07",
        // measurementId: "G-WT1E7NLKKS"
        apiKey: "AIzaSyASZZDm6yLAZMwcLvX9QblnifTXtTy0J4Y",
        authDomain: "rtku-57612.firebaseapp.com",
        projectId: "rtku-57612",
        storageBucket: "rtku-57612.appspot.com",
        messagingSenderId: "330600766510",
        appId: "1:330600766510:web:8f9b1779e8f763b48413bf",
        measurementId: "G-WMYLEPB12M"
    };

  firebase.initializeApp(firebaseConfig);
</script>

<script type="text/javascript">

    window.onload=function () {
      render();
    };

    function render() {
      window.recaptchaVerifier=new firebase.auth.RecaptchaVerifier('recaptcha-container');
      recaptchaVerifier.render();

      // window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier("recaptcha-container", {
      //   size: "invisible",
      //   callback: function(response) {
      //     // reCAPTCHA solved - will proceed with submit function
      //     console.log(response);
      //   },
      //   "expired-callback": function() {
      //     // Reset reCAPTCHA?
      //   }
      // });
    }

    
    function phoneSendAuth() {
      var number = $("#number").val();
      var code = "332132";
      var appVerifier = window.recaptchaVerifier;
      
      firebase.auth().signInWithPhoneNumber(number, appVerifier).then(function (confirmationResult) {
        window.confirmationResult=confirmationResult;
          // console.log(window.recaptchaVerifier);
          coderesult=confirmationResult;
          console.log(coderesult);
          $("#sentSuccess").text("Message Sent Successfully.");
          $("#sentSuccess").show();
        }).catch(function (error) {
          $("#error").text(error.message);
          $("#error").show();
        });
    }

    function codeverify() {
        var code = $("#verificationCode").val();
        coderesult.confirm(code).then(function (result) {
            var user=result.user;
            console.log(user);
            $("#successRegsiter").text("you are register Successfully.");
            $("#successRegsiter").show();
        }).catch(function (error) {
            $("#error").text(error.message);
            $("#error").show();

        });
    }
</script>
</body>
</html>