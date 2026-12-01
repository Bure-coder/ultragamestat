<?php require_once('..\module\header.php'); ?>
<?php require_once('module\headerSummon.php'); ?>


<?php

	$getBanner = "SELECT banner.BANNER_ID, banner.Name as BannerName, banner.DateStart, banner.DateEnd, hero.ELEM_ID
			FROM banner 
			LEFT JOIN bannerhero ON banner.BANNER_ID = bannerhero.BANNERHERO_ID
			LEFT JOIN hero ON bannerhero.HERO_ID = hero.HERO_ID
			WHERE banner.Active = 1
			ORDER BY DateStart";
	$resultBanner = mysqli_query($connect, $getBanner);

?>

<!-- <div class="gameContainer"> -->

	<div class="bannerList">

		<h1>Summon Heroes</h1>

		<?php
			while($row = mysqli_fetch_array($resultBanner)){

			$bannerId = $row['BANNER_ID'];

			$getBannerElem = "SELECT bannerhero.BANNERHERO_ID, hero.ELEM_ID
				FROM bannerhero
				LEFT JOIN hero ON bannerhero.HERO_ID = hero.HERO_ID
				WHERE bannerhero.BANNER_ID = $bannerId";

			$resultBannerElem = mysqli_query($connect, $getBannerElem);
		?>

		<div class="bannerItem">
			<h2 class="paperBanner"><?=$row['BannerName']?></h2>
			<div class="bannerInt">
				<div class="orbList">
					<?php
						while($rowElem = mysqli_fetch_array($resultBannerElem)){
							if($rowElem['ELEM_ID'] == 6){ $rowElem['ELEM_ID'] = 5;}
					?>
						<a href="javascript:;" class="btSummonOrb small btSummonOrb<?=$rowElem['ELEM_ID']?>"><span class="pattern"></span></a>
					<?php
						}
					?>
				</div>

				<div class="bannerMenu">
					<a href="javascript:;" class="btAppearance" rel="<?=$row['BANNER_ID']?>">Appearance Rates</a>
					<a href="javascript:;" class="btBannerDetail" rel="<?=$row['BANNER_ID']?>">Details</a>
				</div>
			</div>

			<a href="javascript:;" class="button btPopup" rel="confirm<?=$row['BANNER_ID']?>">Summon <span>5</span> orbs</a>

			<div id="confirm<?=$row['BANNER_ID']?>" class="popup confirmWindow">
				<p>Spend 5 orbs<br>Are you sure?</p>
				<a href="javascript:;" class="btClose">No</a>
				<a href="summon.php?id=<?=$row['BANNER_ID']?>" class="btConfirm">Yes</a>
			</div>
		</div>


		<?php
			}
		?>

		<?php
			/*while($row = mysqli_fetch_array($resultSummon)){
				$heroId = $row['HERO_ID'];
				$heroName = $row['HeroName'];
			}*/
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

<?php //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>"; ?>

<script type="text/javascript">
	
	$('.btPopup').click(function(){
	    $('#confirm1').show();
	});

	$('.btClose').click(function(){
	    $('.confirmWindow').hide();
	});

	/*$('.btConfirm').click(function(){
	    $('#formBanner').submit();
	});*/

</script>


</body>
</html> 
