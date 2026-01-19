<?php
$nationalHolidays = [
    ["name"=>"New Year's Day","date"=>"January 1, 2026","type"=>"Regular Holiday","img"=>"https://media.istockphoto.com/id/2189922957/photo/happy-new-year-new-years-eve-silvester-new-year-celebration-greeting-card-new-year-card-year.webp?b=1&s=612x612&w=0&k=20&c=iQiNKyxpjTjwx6El0o4hdLffzV7AtugFdiGsFHs34dM="],
    ["name"=>"Araw ng Kagitingan","date"=>"April 9, 2026","type"=>"Regular Holiday","img"=>"https://media.philstar.com/images/the-philippine-star/headlines/20160410/Mt.Samat-Bataan-Araw-ng-Kagitingan.jpg"],
    ["name"=>"Maundy Thursday","date"=>"April 2, 2026","type"=>"Regular Holiday","img"=>"https://www.maturetimes.co.uk/wp-content/uploads/2016/03/Maundy-thursday-848x478.jpg"],
    ["name"=>"Good Friday","date"=>"April 3, 2026","type"=>"Regular Holiday","img"=>"https://www.learnreligions.com/thmb/U67lw_hNOHwO5OGSewFWyCNwPqE=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/GoodFriday-157430484-5c7d8fe2c9e77c0001d19db3.jpg"],
    ["name"=>"Labor Day","date"=>"May 1, 2026","type"=>"Regular Holiday","img"=>"https://www.lumina.com.ph/assets/news-and-blogs-photos/Labor-Day-as-a-National-Holiday-and-How-to-Celebrate-it/2-Labor-Day-as-a-National-Holiday-and-How-to-Celebrate-it-v2.webp"],
    ["name"=>"Independence Day","date"=>"June 12, 2026","type"=>"Regular Holiday","img"=>"https://cavite.gov.ph/home/wp-content/uploads/2018/06/PRRD-Kalayaan-061218.jpg"],
    ["name"=>"Ninoy Aquino Day","date"=>"August 21, 2026","type"=>"Special Non-Working Holiday","img"=>"https://upload.wikimedia.org/wikipedia/commons/3/3b/Ninoy_Aquino.jpg"],
    ["name"=>"National Heroes Day","date"=>"August 31, 2026","type"=>"Regular Holiday","img"=>"https://rossdecastro.wordpress.com/wp-content/uploads/2015/03/0g-bnr-national-heroes-day.png"],
    ["name"=>"All Saints’ Day","date"=>"November 1, 2026","type"=>"Special Holiday","img"=>"https://preview.redd.it/happy-all-saints-day-v0-kh2v3k7g3ayd1.png?auto=webp&s=34a9232ff860f354eaf70e859ef3391bf9e26ba1"],
    ["name"=>"Bonifacio Day","date"=>"November 30, 2026","type"=>"Regular Holiday","img"=>"https://upload.wikimedia.org/wikipedia/commons/thumb/6/6e/Andr%C3%A9s_Bonifacio.jpg/330px-Andr%C3%A9s_Bonifacio.jpg"],
    ["name"=>"Christmas Day","date"=>"December 25, 2026","type"=>"Regular Holiday","img"=>"https://cit.travel/wp-content/uploads/2022/11/europe-christmas-market.jpg"],
    ["name"=>"Rizal Day","date"=>"December 30, 2026","type"=>"Regular Holiday","img"=>"https://upload.wikimedia.org/wikipedia/commons/c/c9/Jose_Rizal_full.jpg"]
];

$pampangaHolidays = [
    ["name"=>"Pampanga Day","date"=>"October 15, 2026","type"=>"Local Holiday","img"=>"https://ardent.com.ph/wp-content/uploads/2021/12/Pampanga-KV_1.jpg"],
    ["name"=>"San Fernando Christmas Festival (Giant Lantern Festival)","date"=>"December 12, 2026","type"=>"Local Holiday / Cultural Event","img"=>"https://images.summitmedia-digital.com/spotph/images/2023/12/20/giant-lantern-festival-main-image-1703053635.jpg"],
    ["name"=>"Fiestang Apo","date"=>"October 28, 2026","type"=>"Local Holiday","img"=>"https://www.pampangadirectory.com/wp-content/uploads/2015/10/Piestang-Apu.png"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pick Your Holiday – PH 2026</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:"Segoe UI",sans-serif;background:#3a3a3a;color:white;}
#app{max-width:1100px;margin:auto;padding:20px;}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
header h1{margin:0;font-size:1.6rem;letter-spacing:2px;}
#datetime{font-size:.85rem;opacity:.8;}
main{display:grid;grid-template-columns:1.2fr 1fr;gap:20px;}
.grid{background:#000;padding:10px;border:4px solid #4aa3ff;display:grid;grid-template-columns:repeat(4,1fr);gap:10px;}
.slot{background:#111;border:2px solid #333;display:grid;place-items:center;cursor:pointer;transition:.2s;}
.slot img{width:60px;opacity:.6;transition:.2s;}
.slot.active{border-color:#4aa3ff;background:#2b6cb0;}
.slot.active img{opacity:1;transform:scale(1.1);}
.preview{background:#000;border:4px solid #4aa3ff;padding:10px;display:grid;grid-template-rows:auto 1fr auto;gap:10px;}
.preview-title{background:#a7cfff;color:#000;text-align:center;font-weight:bold;padding:6px;}
.preview img{width:100%;max-height:250px;object-fit:cover;border:3px solid white;}
.preview-info{background:#a7cfff;color:black;padding:8px;font-size:.9rem;}
footer{margin-top:10px;text-align:center;font-size:.8rem;opacity:.8;}
h2{color:#4aa3ff;margin:10px 0 5px 0;font-size:1.2rem;text-align:left;}
</style>
</head>
<body>
<div id="app">
<header>
  <h1>PICK YOUR HOLIDAY – PH 2026</h1>
  <div id="datetime"></div>
</header>

<main>
  <div>
    <h2>National Holidays</h2>
    <div class="grid" id="nationalGrid">
      <?php foreach($nationalHolidays as $i => $h): ?>
        <div class="slot <?php echo $i===0?'active':''; ?>" data-name="<?php echo htmlspecialchars($h['name']); ?>" data-date="<?php echo htmlspecialchars($h['date']); ?>" data-type="<?php echo htmlspecialchars($h['type']); ?>" data-img="<?php echo htmlspecialchars($h['img']); ?>">
          <img src="<?php echo htmlspecialchars($h['img']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>">
        </div>
      <?php endforeach; ?>
    </div>

    <h2>Pampanga Local Holidays</h2>
    <div class="grid" id="localGrid">
      <?php foreach($pampangaHolidays as $i => $h): ?>
        <div class="slot <?php echo $i===0?'active':''; ?>" data-name="<?php echo htmlspecialchars($h['name']); ?>" data-date="<?php echo htmlspecialchars($h['date']); ?>" data-type="<?php echo htmlspecialchars($h['type']); ?>" data-img="<?php echo htmlspecialchars($h['img']); ?>">
          <img src="<?php echo htmlspecialchars($h['img']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>">
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="preview">
    <div class="preview-title" id="pTitle"><?php echo htmlspecialchars($nationalHolidays[0]['name']); ?></div>
    <img id="pImg" src="<?php echo htmlspecialchars($nationalHolidays[0]['img']); ?>">
    <div class="preview-info" id="pInfo">
      Date: <?php echo htmlspecialchars($nationalHolidays[0]['date']); ?><br>
      Type: <?php echo htmlspecialchars($nationalHolidays[0]['type']); ?>
    </div>
  </div>
</main>

<footer id="zones"></footer>
</div>

<script>
function updateDateTime(){
  document.getElementById("datetime").textContent =
    new Date().toLocaleString("en-PH");
}
setInterval(updateDateTime,1000);
updateDateTime();

function updateZones(){
  const now = new Date();
  document.getElementById("zones").textContent =
  `PH: ${now.toLocaleTimeString("en-US",{timeZone:"Asia/Manila"})} | 
   JP: ${now.toLocaleTimeString("en-US",{timeZone:"Asia/Tokyo"})} | 
   US: ${now.toLocaleTimeString("en-US",{timeZone:"America/New_York"})} | Created by: Justin Ballan`;
}
setInterval(updateZones,1000);
updateZones();

document.querySelectorAll('.slot').forEach(slot => {
  slot.addEventListener('click', () => {
    const parentGrid = slot.parentElement;
    parentGrid.querySelectorAll('.slot').forEach(s => s.classList.remove('active'));
    slot.classList.add('active');
    showHoliday({
      name: slot.dataset.name,
      date: slot.dataset.date,
      type: slot.dataset.type,
      img: slot.dataset.img
    });
  });
});

function showHoliday(h){
  document.getElementById('pTitle').textContent = h.name;
  document.getElementById('pImg').src = h.img;
  document.getElementById('pInfo').innerHTML = `Date: ${h.date}<br>Type: ${h.type}`;
}
</script>
</body>
</html>
