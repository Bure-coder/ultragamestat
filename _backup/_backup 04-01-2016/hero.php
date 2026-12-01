<?php require_once('module\header.php'); ?>

<p>Burarria - Hero</p>
<table border="0">
    <thead>
    	<td>ID<td>Name</td><td>Job</td><td>Elem</td>
    </thead>
	
	<?php
		while($row = mysql_fetch_array($resultHero)){
			echo '<tr><td>'.$row['HERO_ID'].'</td>
				  <td>'.$row['HeroName'].'</td>
				  <td>'.$row['JobName'].'</td>
				  <td>'.$row['Element'].'</td>';
			echo '</tr>';
		}
	?>
	
	<tr>
    	<form name="formAddHero" method="post" action="">
			<td><input type="text" name="addID" id="addID" value="" size="2"></td> 
            <td><input type="text" name="addName" id="addName" value="" size="10"></td> 
            <td><select name="addJob" id="addJob">
            	<option value=" - " selected>-Job-</option>
				<?php
					while($row = mysql_fetch_array($resultJob)){
						echo '<option value="'.$row['JOB_ID'].'">'.$row['Name'].'</option>';
					}
				?>
            </select></td>
			
            <td><select name="addElem" id="addElem">
            	<option value=" - " selected>-Elem-</option>
				<?php
					while($row = mysql_fetch_array($resultElem)){
						echo '<option value="'.$row['ELEM_ID'].'">'.$row['Element'].'</option>';
					}
				?>
            </select></td>
			<td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddHero" id="setAddHero" value="setAddHero">
        </form>
    </tr>
	
	
</table>

<?php

	
?>

    


</body>
</html> 
