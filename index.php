<?php include 'includes/connection.php';?>
<?php include 'includes/header.php';?>

<head>
	<style>
		h1{
			margin-top: -90px;
			text-align: center;
			font-size: 100px;
			font-family: "Protest Guerrilla", sans-serif;
  			font-weight: 400;
  			font-style: normal;
			color:#fee50f;
			text-shadow: 6px 8px 8px #000000;
			animation: fadeInAnimation 1s ease-in forwards;
		}
			@keyframes fadeInAnimation {
        from {
            opacity: 0; /* Start from fully transparent */
        }
        to {
            opacity: 1; /* End with full opacity */
        }
    }
	h1:hover{
		color: greenyellow;
	}
		
	body{
		background-image: url('images/bcaspotu_bg-animation.gif');
		background-size: cover;
		background-repeat: no-repeat;
	}
		.g{
			float: right;
			margin-top: 40px;
			color: black;
			font-size: 20px;
			letter-spacing: 4px;
			margin-right: 550px;

			font-family: "Teko", sans-serif;
  			font-optical-sizing: auto;
  			font-weight: bolder;
  			font-style: normal;
			  transform: translatey(10px);
		}
		a:hover{
		color:greenyellow;
		transform: translatey(10px);
	}
		img{
		width: 300px;

		padding-left: 3px;
		margin-left:500px ;

		
		}
		h2{
			float: right;
			margin-top: 250px;
			color: black;
			font-size: 20px;
			text-decoration: none;
			margin-right: 100PX;

		}
		.i{
			margin-top: 80px;
			color: black;
			font-size: 20px;
			letter-spacing: 4px;
			margin-left: 510px;
			font-family: "Teko", sans-serif;
  			font-optical-sizing: auto;
 			font-weight: bolder;
  			font-style: normal;
			  transform: translatey(10px);
		}
		p{
			letter-spacing: 4px;
		}
		a{
			color: #fee50f;
		}
		
	</style>
</head>
<br><br>
<body>
	<h1>WELCOME TO BCASPOTu</h1>
	<div clas="d">
	<a href="about.php"	><img src="images\inweblogo.png"></a>
<div class="g">

		<p>NEW USER?<a href="signup.php"><u>SIGN UP</u></a></p>
	</div>
	<div class="i">
	 <p>ALREADY AN USER?<a href="login.php"><u>LOG IN</u></a></p>
	</div>
</body>