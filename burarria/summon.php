<?php require_once('..\module\header.php'); ?>
<?php require_once('module\headerSummon.php'); ?>


<?php
	

	if(mysqli_num_rows($resultUserBanner) > 0){

		mysqli_data_seek($resultUserBanner, 0);
	    while($row = mysqli_fetch_array($resultUserBanner)){
	    	$NbSummon = $row['NbSummon'];
	    	$Bonus = $row['Bonus'];

	    	$colorArray[1] = $row['ColorPos1'];
	    	$colorArray[2] = $row['ColorPos2'];
	    	$colorArray[3] = $row['ColorPos3'];
	    	$colorArray[4] = $row['ColorPos4'];
	    	$colorArray[5] = $row['ColorPos5'];
	    }

	    $getUserSummon = "SELECT USERSUMMON_ID, HERO_ID, Pos
					FROM userSummon WHERE USERBANNER_ID = $userbannerId";
		$resultUserSummon = mysqli_query($connect, $getUserSummon);

		if(mysqli_num_rows($resultUserSummon) < 4 ){ $orbCost = 4; }else{ $orbCost = 3; }

	} else {

	    $queryUpdateUser = "UPDATE user SET Orbs = Orbs - 5 WHERE USER_ID = $userId;";
		$resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

		$orbCost = 0;

		$i = 1;
		while($row = mysqli_fetch_array($resultElemChance)){
			$colorChance = round($row['elemCount']/$row['heroCount']*100);

			if ($i == 1) { $colorChance1 = round($row['elemCount']/$row['heroCount']*100); }
			elseif ($i == 2) { $colorChance2 = $colorChance1 + $colorChance; }
			elseif ($i == 3) { $colorChance3 = $colorChance2 + $colorChance; }
			elseif ($i == 4) { $colorChance4 = $colorChance3 + $colorChance; }
			elseif ($i == 5) { $colorChance5 = $colorChance4 + $colorChance; }
			$i++;
		}

		for ($x = 1; $x <= 5; $x++) {
		 
			$randColor = rand(1,100);

			if( $randColor <= $colorChance1){
				$orbColor = 1; 
			}elseif( $randColor > $colorChance1 && $randColor <= $colorChance2){
				$orbColor = 2; 
			}elseif( $randColor > $colorChance2 && $randColor <= $colorChance3){
				$orbColor = 3;
			}elseif( $randColor > $colorChance3 && $randColor <= $colorChance4){
				$orbColor = 4;
			}elseif( $randColor > $colorChance4 && $randColor <= 100){
				$orbColor = 5;
			}

			$colorArray[$x] = $orbColor;

		}

	    $queryAddUserBanner = "INSERT INTO userbanner (`USER_ID`, `BANNER_ID`, `ColorPos1`, `ColorPos2`, `ColorPos3`, `ColorPos4`, `ColorPos5`) 
	    					   VALUES ('$userId', '$bannerId', '$colorArray[1]', '$colorArray[2]', '$colorArray[3]', '$colorArray[4]', '$colorArray[5]');";
		$resultAddUserBanner = mysqli_query($connect, $queryAddUserBanner);
		
	}

	if(isset($_POST['formSummonSent']) ){

		$queryUpdateUser = "UPDATE userbanner SET NbSummon = $NbSummon+1, Bonus = $Bonus+1 WHERE USER_ID = $userId AND Active = 1;";
		$resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

		$queryUpdateUser = "UPDATE user SET Orbs = Orbs - $orbCost WHERE USER_ID = $userId;";
		$resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
		
	}


?>

<svg class="star-source" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  <defs>
    <g id="icon-star">
      <path d="M20.388,10.918L32,12.118l-8.735,7.749L25.914,31.4l-9.893-6.088L6.127,31.4l2.695-11.533L0,12.118
               l11.547-1.2L16.026,0.6L20.388,10.918z" />
    </g>  
  </defs>
</svg>

<!-- <div class="gameContainer"> -->
	<div class="summonContainer">
		<form id="formSummon" name="formSummon" method="post">
			<input type="hidden" id="formSummonSent" name="formSummonSent" value="1">
			<input type="hidden" id="colorPos" name="colorPos" value="">
			<input type="hidden" id="colorType" name="colorType" value="">

			<div class="summonInt">
				<?php

					$p = 1;
					foreach ($colorArray as &$i) {
					    echo '<a href="javascript:;" class="btSummonOrb btSummonOrb'.$i.' btSummonPos'.$p.'" rel="'.$i.'" relPos="'.$p.'">
					    		<span class="pattern"></span><div id="sparkle'.$p.'" class="orbSparkle"></div>
					    	  </a>';
					    $p++;
					}

					if(mysqli_num_rows($resultUserBanner) > 0){
						while($row = mysqli_fetch_array($resultUserSummon)){
							$heroId = $row['HERO_ID'];
							echo '<span class="heroSummoned heroPos'.$row['Pos'].'" style="background-image:url(DATA/HERO/'.$heroId.'_spr.png);"></span>';
					    }
					}

				?>
			</div>

			<div class="popup confirmWindow">
				<p><?php if($orbCost > 0){ echo "Spend ".$orbCost." orbs.";  }  ?> Are you sure?</p>
				<a href="javascript:;" class="btClose">No</a>
				<a href="javascript:;" class="btConfirm">Yes</a>
			</div>

			<div class="popup stopWindow">
				<p>Stop summoning?</p>
				<a href="javascript:;" class="btClose">No</a>
				<a href="banner.php?stop=1" class="btStopSummon">Yes</a>
			</div>
		</form>
	</div>

	<a href="javascript:;" id="btStopSummon" class="button btBackArrow">&lt;</a>

	<div id="blocSummonResult" class="summonResult fade-in">

		<?php
			
			if(isset($_POST['formSummonSent']) ){

				while($row = mysqli_fetch_array($resultSummon)){
					$heroId = $row['HERO_ID'];
					$heroName = $row['HeroName'];
				}

		?>

		<div id="btPortrait" class="charPortrait"></div>

		<div class="resultHeader">
			<div class="resultStar"></div>
			<div class="resultTitle">
				<span class="name"><?=$heroName?></span>
				<span class="star<?=$rarityName?>">
					<?php 
						for ($x = 1; $x <= $rarityName; $x++) {
						    echo '<svg class="starIcon"><use xlink:href="#icon-star" x="0" y="0" /></svg>';
						}
					?>
				</span>
			</div>
		</div>

		<table border="0" cellpadding="0" cellspacing="0" class="">
		    <thead>
		    	<td>Type</td><td>HP</td><td>Atk</td><td>Spd</td><td>Def</td><td>Res</td>
		    </thead>

		    <?php
		    	mysqli_data_seek($resultSummon, 0);
				while($row = mysqli_fetch_array($resultSummon)){

					$statHP = $row['BaseHP'] + $statModifier;
					$statAtk = $row['BaseAtk'] + $statModifier;
					$statSpd = $row['BaseSpd'] + $statModifier;
					$statDef = $row['BaseDef'] + $statModifier;
					$statRes = $row['BaseRes'] + $statModifier;

					$statHPtxt = "";
					$statAtktxt = "";
					$statSpdtxt = "";
					$statDeftxt = "";
					$statRestxt = "";

					//if($randStatPlus != $randStatMin){
						if ($randStatPlus == 1) { $statHP = $statHP +=1; $statHPtxt = " (+1)"; }
						elseif ($randStatMin == 1) { $statHP = $statHP -=1; $statHPtxt = " (-1)"; }

						if ($randStatPlus == 2) { $statAtk = $statAtk +=1; $statAtktxt = " (+1)"; } 
						elseif ($randStatMin == 2) { $statAtk = $statAtk -=1; $statAtktxt = " (-1)"; }

						if ($randStatPlus == 3) { $statSpd = $statSpd +=1; $statSpdtxt = " (+1)"; } 
						elseif ($randStatMin == 3) { $statSpd = $statSpd -=1; $statSpdtxt = " (-1)"; }

						if ($randStatPlus == 4) { $statDef = $statDef +=1; $statDeftxt = " (+1)"; } 
						elseif ($randStatMin == 4) { $statDef = $statDef -=1; $statDeftxt = " (-1)"; }

						if ($randStatPlus == 5) { $statRes = $statRes +=1; $statRestxt = " (+1)"; } 
						elseif ($randStatMin == 5) { $statRes = $statRes -=1; $statRestxt = " (-1)"; }
					//}

					

					if(isset($_GET['color']) ){
						$queryAddHero = "INSERT INTO userhero (`USER_ID`, `HERO_ID`, `Rarity`, `HP`, `Atk`, `Spd`, `Def`, `Res`) 
										 VALUES (1, $heroId, $rarityName, $statHP, $statAtk, $statSpd, $statDef, $statRes );";
						$resultAddHero = mysqli_query($connect, $queryAddHero);
						//echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
						//echo $queryAddHero;
						//print_r($resultAddHero);
						//header("Location:index.php");
					}

					echo '<tr>
						  <td><span class="classIcon color'.$row['ELEM_ID'].'"></span> '.$row['Type'].'</td>
						  <td>'.$statHP.$statHPtxt.'</td>
						  <td>'.$statAtk.$statAtktxt.'</td>
						  <td>'.$statSpd.$statSpdtxt.'</td>
						  <td>'.$statDef.$statDeftxt.'</td>
						  <td>'.$statRes.$statRestxt.'</td>';
					echo '</tr>';
				}
			?>
			
		</table>

		<?php
			} /* form summon sent */
		?>

	</div>

	
</div> 
<!-- /gameContainer -->


<br>

<table border="0" cellpadding="0" cellspacing="0">
    <thead>
    	<td>ID<td>Name</td><td>Job</td><td>Elem</td><td>Type</td><td>Weapon1</td>
    </thead>
	
	<?php
		$nb = 1;
		while($row = mysqli_fetch_array($resultHero)){
			echo '<tr><td>'.$nb.'</td>
				  <td>'.$row['HeroName'].'</td>
				  <td>'.$row['JobName'].'</td>
				  <td>'.$row['Element'].'</td>
				  <td>'.$row['Type'].'</td>
				  <td>'.$row['Weapon1'].'</td>';
			echo '</tr>';
			$nb++;
		}
	?>
	
	<tr>
    	<form name="formAddHero" method="post" action="">
			<td><input type="text" name="addID" id="addID" value="" size="2"></td> 
            <td><input type="text" name="addName" id="addName" value="" size="10"></td> 
            <td><select name="addJob" id="addJob">
            	<option value=" - " selected>-Job-</option>
				<?php
					while($row = mysqli_fetch_array($resultJob)){
						echo '<option value="'.$row['JOB_ID'].'">'.$row['Name'].'</option>';
					}
				?>
            </select></td>
			
            <td><select name="addElem" id="addElem">
            	<option value=" - " selected>-Elem-</option>
				<?php
					while($row = mysqli_fetch_array($resultElem)){
						echo '<option value="'.$row['ELEM_ID'].'">'.$row['Element'].' ('.$row['elemCount'].')</option>';
					}
				?>
            </select></td>

            <td><select name="addType" id="addType">
            	<option value=" - " selected>-Type-</option>
				<?php
					while($row = mysqli_fetch_array($resultType)){
						echo '<option value="'.$row['TYPE_ID'].'">'.$row['Name'].' ('.$row['TypeCount'].')</option>';
					}
				?>
            </select></td>

            <td><select name="addTypeElem" id="addTypeElem">
            	<option value=" - " selected>-Type-</option>
				<?php
					while($row = mysqli_fetch_array($resultTypeElem)){
						echo '<option value="'.$row['ELEM_ID'].'">'.$row['Element'].' ('.$row['elemCount'].')</option>';
						$elemID = $row['ELEM_ID'];

						$getTypeElem2 = "SELECT elem.ELEM_ID, elem.Element, COUNT(DISTINCT hero.HERO_ID) as TypeCount, type.Name as typeName
									FROM elem 
									LEFT JOIN hero ON elem.ELEM_ID = hero.ELEM_ID AND hero.Active = 1
									LEFT JOIN type ON hero.TYPE_ID = type.TYPE_ID 
									WHERE elem.ELEM_ID = $elemID
									GROUP BY type.TYPE_ID
									ORDER BY type.TYPE_ID";
						$resultTypeElem2 = mysqli_query($connect, $getTypeElem2);

						while($row2 = mysqli_fetch_array($resultTypeElem2)){
							echo '<option value="'.$row2['TYPE_ID'].'"> --'.$row2['typeName'].' ('.$row2['TypeCount'].')</option>';
						}

					}
				?>
            </select></td>

			<td><input type="submit" name="button" id="button" value=">"></td>
            <input type="hidden" name="setAddHero" id="setAddHero" value="setAddHero">
        </form>
    </tr>
	
	
</table>

<?php echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>"; ?>

<script type="text/javascript">

	$('.btSummonOrb').click(function(){
	    $('#colorPos').val( $(this).attr('relPos') );
	    $('#colorType').val( $(this).attr('rel') );
	    $('.confirmWindow').show();
	});

	$('#btStopSummon').click(function(){
	    $('.stopWindow').show();
	});

	$('.btClose').click(function(){
	    $('#colorPos').val('');
	    $('#colorType').val('');
	    $('.popup').hide();
	});

	$('#btPortrait').click(function(){
	    $('#blocSummonResult').hide();
	});

	$('.btConfirm').click(function(){
	    $('#formSummon').submit();
	});

	const app = document.getElementById('sparkle1')
	const app2 = document.getElementById('sparkle2')

	var imgPath = "gx/star.svg";

	const myRand = () => {
	  let r = 50
	  while (40 < r && r < 60) {
	    r = Math.random() * 100
	  }
	  return r
	}

	for (let i = 0; i < 10; i++) {
	  const delay = Math.random() + 's';
	  const el = document.createElement('img')
	  el.src            = imgPath
	  el.className      = 'glitter-star'
	  el.style.top      = myRand() + '%'
	  el.style.left     = myRand() + '%'
	  el.style.animationDelay       = delay
	  el.style.msAnimationDelay     = delay
	  el.style.webkitAnimationDelay = delay
	  el.style.monAnimationDelay    = delay
	  app.appendChild(el)

	  const el2 = document.createElement('img')
	  el2.src            = imgPath
	  el2.className      = 'glitter-star'
	  el2.style.top      = myRand() + '%'
	  el2.style.left     = myRand() + '%'
	  el2.style.animationDelay       = delay
	  el2.style.msAnimationDelay     = delay
	  el2.style.webkitAnimationDelay = delay
	  el2.style.monAnimationDelay    = delay
	  app2.appendChild(el2)
	}


</script>


</body>
</html> 
