<?php

session_start();
include "config.php";

$user_id=$_SESSION['user_id'];

$sql="SELECT * FROM journal
WHERE user_id='$user_id'
ORDER BY id DESC";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){

echo "

<div style='
text-align:center;
padding:40px;
font-size:20px;
color:#777;'>

📖 <br><br>

No journal entries yet.

<br><br>

Start writing your first memory!

</div>";

exit();

}

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="entry" data-date="<?php echo $row['entry_date'];?>">

<h3><?php echo htmlspecialchars($row['title']);?></h3>

<p><b>📅 Date:</b> <?php echo $row['entry_date'];?></p>

<p><b>😊 Mood:</b> <?php echo htmlspecialchars($row['mood']);?></p>

<p><?php echo nl2br(htmlspecialchars($row['content']));?></p>

<p>

<small>

🕒

<?php echo date("d M Y h:i A",
strtotime($row['created_at']));?>

</small>

</p>

<button onclick="editEntry(

'<?php echo $row['id'];?>',

'<?php echo addslashes($row['title']);?>',

'<?php echo $row['entry_date'];?>',

'<?php echo addslashes($row['mood']);?>',

`<?php echo addslashes($row['content']);?>`

)">

✏️ Edit

</button>

<button onclick="deleteEntry(<?php echo $row['id'];?>)">

🗑️ Delete

</button>

</div>

<?php
}
?>