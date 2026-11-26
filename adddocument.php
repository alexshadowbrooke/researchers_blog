<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
	<nav>
        <div>
            <a href= "index.php"><h1>Blog</h1></a>
        </div>
        <div>
            <a href= "adddocument.php">Add Document</a>
        </div>
        <i class="fa-solid fa-burger" id="hamburger"></i>
    </nav>
    <div id= "menu" style= "display: none">
        <a href= "adddocument.php"> Add Document </a>
    </div>

<script>
    const hamburger = document.getElementById("hamburger");
    const menu = document.getElementById("menu");
    hamburger.onclick= function (){
        if(menu.style.display == "none"){
            menu.style.display= "flex";
        }
        else{
            menu.style.display= "none";
        }

    }
</script>
	<h1 class= "title">Add Document</h1>
	<div class= "centerdiv">
		<form class="adddocumentform" action= "savedocument.php" method= "post" enctype="multipart/form-data">
			<label>Title </label><input type= "text" name= "title">
			<label> Description </label><input type="textarea" name= "description">
			<label> Upload PDF </label><input type="file" name="pdf">
			<input type= "submit" value= "submit">
		</form>
	</div>
		<button class="adddocumentbutton"><a href="index.php">Go back Home</a></button>
</body>
</html>