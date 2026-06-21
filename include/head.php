<?php
	
	include 'include/config.php';
	include 'include/functions.php';
	
	$data_array = selectQuery("SELECT * FROM meta_tag where id ='1'");
	
?>


<HTML lang="en">
<HEAD>
<title>Client Management | Admin</title>
    <meta http-equiv="Content-Language" content="en-us" />
	<meta name="language" 				content="en-us" />
	<meta http-equiv="Content-Type" 	content="text/html; charset=latin1" />
	<meta charset="UTF-8">
	<meta name="viewport" 				content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
	<meta name="classification" 		content="religion content" />
	<meta name="distribution" 			content="Global" />
	<meta name="rating" 				content="General" />
	<meta name="robots" 				content="<?php echo $data_array['data']['0']['robots'];?>" />
	<meta name="revisit-after" 			content="" />
	<meta name="creator" 				content="Muhammad Manamil" />
	<meta name="publisher" 				content="http://twh360.com/" />
	<meta name="description" 			content="<?php echo $data_array['data']['0']['description'];?>" />
	<meta name="keywords" 				content="<?php echo $data_array['data']['0']['keywords'];?>">
	
	
		<link rel="shortcut icon" href="images/fav_icon.png" type="image/x-icon">
		
	<link rel="stylesheet" type="text/css" href="css/reset.css">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/font-style.css">
	<link rel="stylesheet" type="text/css" href="css/owl.carousel.css">
	<link rel="stylesheet" type="text/css" href="css/customize.css">
	<link rel="stylesheet" type="text/css" href="css/darktheme.css">
	
	<link rel="stylesheet" type="text/css" href="<?php echo"$url_domain/css/photoswipe.css";?>">
	<link rel="stylesheet" type="text/css" href="<?php echo"$url_domain/css/default-skin/default-skin.css";?>">
	
	<script type="text/javascript" src="js/jquery-3.2.1.slim.min.js"></script>
	<script type="text/javascript" src="js/jquery-2.2.0.js"></script>
	<script type="text/javascript" src="js/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script type="text/javascript" src="js/customize.js"></script>
	<script type="text/javascript" src="js/print-tracker.js"></script>
	<script src="ckeditor/ckeditor.js"></script>
	
	
	
	<script type="text/javascript" src="<?php echo"$url_domain/js/photoswipe.min.js"?>"></script>
	<script type="text/javascript" src="<?php echo"$url_domain/js/photoswipe-ui-default.min.js"?>"></script>
	<script type="text/javascript" src="<?php echo"$url_domain/js/photoswipe-custom.js"?>"></script>
<script>
  (function(window){
    function _parseTime(t){
      if (!t) return null;
      var parts = t.split(':');
      if (parts.length < 1) return null;
      var hh = parseInt(parts[0],10)||0;
      var mm = parseInt(parts[1],10)||0;
      return hh*60 + mm;
    }
    function _getSchedule(){
      try{
        var raw = localStorage.getItem('themeSchedule');
        if (raw) return JSON.parse(raw);
      }catch(e){}
      return { light: '07:00', dark: '19:00' };
    }
    function getScheduledTheme(){
      var sched = _getSchedule();
      var darkMin = _parseTime(sched.dark);
      var lightMin = _parseTime(sched.light);
      var now = new Date();
      var cur = now.getHours()*60 + now.getMinutes();
      // If dark starts later in day (e.g. 19:00) and light starts earlier (07:00)
      if (darkMin === null || lightMin === null) return (now.getHours() >= 19 || now.getHours() < 7) ? 'dark' : 'light';
      // dark if current is in [darkMin, lightMin) modulo 24h
      var diff = (cur - darkMin + 1440) % 1440;
      var span = (lightMin - darkMin + 1440) % 1440;
      return diff < span ? 'dark' : 'light';
    }
    function getActiveTheme(){
      try {
        var manual = localStorage.getItem('themeManual');
        if (manual === 'dark' || manual === 'light') return manual;
      } catch(e) {}
      return getScheduledTheme();
    }
    function applyTheme(theme){
      if (theme === 'dark') document.documentElement.setAttribute('data-theme','dark');
      else document.documentElement.removeAttribute('data-theme');
    }
    window.AppTheme = {
      _lastBoundary: '',
      getScheduledTheme: getScheduledTheme,
      getActiveTheme: getActiveTheme,
      applyTheme: applyTheme,
      setManual: function(theme){
        try { localStorage.setItem('themeManual', theme); } catch(e) {}
        applyTheme(theme);
      },
      clearManualAndApplySchedule: function(){
        try {
          localStorage.removeItem('themeManual');
        } catch(e) {}
        applyTheme(getScheduledTheme());
      },
      tickBoundary: function(){
        try{
          var sched = _getSchedule();
          var darkMin = _parseTime(sched.dark);
          var lightMin = _parseTime(sched.light);
          var now = new Date();
          var cur = now.getHours()*60 + now.getMinutes();
          var check = function(bound){
            var d = (cur - bound + 1440) % 1440;
            return d >= 0 && d < 2; // within first 2 minutes
          };
          if (check(darkMin) || check(lightMin)){
            var key = now.toDateString() + '-' + now.getHours() + '-' + now.getMinutes();
            if (window.AppTheme._lastBoundary !== key){
              window.AppTheme._lastBoundary = key;
              window.AppTheme.clearManualAndApplySchedule();
              return true;
            }
          }
        }catch(e){}
        return false;
      }
    };
    applyTheme(getActiveTheme());
    window.addEventListener('DOMContentLoaded', function(){
      document.documentElement.classList.remove('theme-init');
    });
  })(window);
</script>
</head>
<body>

<?php
	if($_SESSION['admin_id']==true)
		include 'include/navbar.php';
?>
