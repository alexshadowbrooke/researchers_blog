<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
?>
<!DOCTYPE html> 
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Blog </title>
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
    <div class= "container" id= "index">
        <?php
        $conn = mysqli_connect("localhost", "root", "", "blog");
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }
//SHOW DOCUMENTS 
        $query = "SELECT * FROM adddocument ORDER BY id DESC";

        $result= mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)){
            $id = $row['id'];
            $title= $row['title'];
            $description = $row['description'];
            $pdfpath = $row['pdf'];
            echo "<div class= 'innercontainer'>";
            echo "<h2> $title </h2>";
            echo $description . "<br>";
            ?>
            <div class= "centerdiv">
                <button><a href="<?= htmlspecialchars($pdfpath) ?>" target= "_blank"> View PDF </a></button>
                <button id="opendiscussion"><a href= "index.php?id=<?= $id ?>">Discussion</a></button>
            </div>
            <hr>
            <?php 
            echo "</div>";
        } 
        ?> 
    </div>

    <?php 
//if id is set, save message to database
    $discussion_id = $_GET["id"] ?? null;
    if (isset($discussion_id)){

        if ($discussion_id !== null && $_SERVER["REQUEST_METHOD"] === "POST") {
            $chat = $_POST['messageinput'];
            if($chat != ""){
                $queryy= "INSERT INTO chatbox(`discussion_id`, `chat`) VALUES ('$discussion_id', '$chat')";
                mysqli_query($conn, $queryy);
            }

        }          
    }
    ?>


    <div id= "pagefordiscussion">
        <div id= "discussion">
            <button id="closechatbox">close chatbox</button>
            <div id="chatbox">
                <?php
            //SHOW MESSAGES 
                if(isset($discussion_id)){
                    $queryy= "SELECT chat FROM chatbox WHERE discussion_id = $discussion_id ORDER BY id DESC";
                    $result= mysqli_query($conn, $queryy);
                    while($row = mysqli_fetch_assoc($result)){
                        echo htmlspecialchars($row["chat"], ENT_QUOTES, "UTF-8");
                        echo "<br>";
                    }

                }
                ?>
            </div>
            <form action= "" method= "POST">
                <div id= "write">
                    <input type= "text" id= "messageinput" name= "messageinput" placeholder="Type your message here..."><button type="submit" id= "sendbutton">Send</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const pagefordiscussion= document.getElementById("pagefordiscussion");
        const closechatbox = document.getElementById("closechatbox");
        const opendiscussion= document.getElementById("opendiscussion");
        opendiscussion.onclick = function (){
                pagefordiscussion.style.display = "block";
            }
        
        closechatbox.onclick= function ()   {
                pagefordiscussion.style.display= "none";
                const url = new URL(window.location);
                    url.searchParams.delete('id');
                    window.history.replaceState({}, document.title, url.pathname);
            }
        

 
    </script>

</body>
</html>