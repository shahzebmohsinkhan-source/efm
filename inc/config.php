<?php
const OWNER_EMAIL='elitefm@gmail.com'; // swap mail() in api.php for PHPMailer SMTP if wanted
const IG='https://www.instagram.com/elite.futbol.media/';
$SERVICES=[
['player-spotlight','Player Spotlight Session',180,'player','One player, one session: sharp portraits and action frames built around their game.'],
['player-reel','Player Highlight Reel',220,'player','A vertical highlight reel cut for the player’s own feed.'],
['team-portrait','Team Portrait Lineup',320,'team','Squad lineups and portraits, ready for socials, sponsors and the clubhouse wall.'],
['match-photo','Match-Day Photo Coverage',450,'match','First whistle to final celebration. Full match coverage for your club or team.'],
['match-reels','Match Photo and Reels',750,'match','Match-day photography paired with vertical video reels, ready to post.'],
['training','Training Content Session',380,'team','Training-ground content that shows the work behind the result.'],
['club-event','Club Event Coverage',500,'event','Presentation days, launches and club nights, covered properly.'],
['tournament','Tournament Day Coverage',850,'event','Gala days and finals, covered across the full day.'],
];
function nav($p){foreach(['index'=>'Home','services'=>'Services','portfolio'=>'Portfolio','about'=>'About','booking'=>'Booking','client'=>'Client'] as $f=>$l)echo '<a href="'.($f=='index'?'./':$f.'.php').'"'.($p==$f?' aria-current="page"':'').'>'.$l.'</a>';}
