<?php
	
	include 'include/config.php';
	include 'include/functions.php';

	// Lightweight meta (avoid hard failure if table empty)
	$data_array = selectQuery("SELECT robots, description, keywords FROM meta_tag WHERE id ='1' LIMIT 1");
	$meta = (isset($data_array['data'][0]) && is_array($data_array['data'][0])) ? $data_array['data'][0] : array(
		'robots' => 'noindex',
		'description' => '',
		'keywords' => ''
	);
	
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
	<meta name="robots" 				content="<?php echo htmlspecialchars($meta['robots']); ?>" />
	<meta name="revisit-after" 			content="" />
	<meta name="creator" 				content="Muhammad Manamil" />
	<meta name="publisher" 				content="http://twh360.com/" />
	<meta name="description" 			content="<?php echo htmlspecialchars($meta['description']); ?>" />
	<meta name="keywords" 				content="<?php echo htmlspecialchars($meta['keywords']); ?>">
	
	
		<link rel="shortcut icon" href="images/fav_icon.png" type="image/x-icon">
		
	<link rel="stylesheet" type="text/css" href="css/reset.css">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/font-awesome.css">
	<link rel="stylesheet" type="text/css" href="css/font-style.css">
	<link rel="stylesheet" type="text/css" href="css/customize.css">
	<link rel="stylesheet" type="text/css" href="css/darktheme.css">
	
	<!-- Critical JS only: one jQuery (full), then bootstrap stack. Heavy/unused libs removed from every-page load. -->
	<script type="text/javascript" src="js/jquery-2.2.0.js"></script>
	<script type="text/javascript" src="js/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script type="text/javascript" src="js/customize.js"></script>
	<script type="text/javascript" src="js/print-tracker.js?v=20261028a"></script>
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
    function getAppliedTheme(){
      return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }
    function getNextBoundaryDate(){
      var sched = _getSchedule();
      var darkMin = _parseTime(sched.dark);
      var lightMin = _parseTime(sched.light);
      if (darkMin === null || lightMin === null) return null;
      var now = new Date();
      var next = null;
      [darkMin, lightMin].forEach(function(boundMin){
        var d = new Date(now);
        d.setSeconds(0, 0);
        d.setHours(Math.floor(boundMin / 60), boundMin % 60, 0, 0);
        if (d <= now) d.setDate(d.getDate() + 1);
        if (!next || d < next) next = d;
      });
      return next;
    }
    function applyTheme(theme){
      var next = theme === 'dark' ? 'dark' : 'light';
      if (getAppliedTheme() === next) return false;
      if (next === 'dark') document.documentElement.setAttribute('data-theme','dark');
      else document.documentElement.removeAttribute('data-theme');
      try {
        document.dispatchEvent(new CustomEvent('appthemechange', { detail: { theme: next } }));
      } catch(e) {}
      return true;
    }
    window.AppTheme = {
      _lastScheduledTheme: getScheduledTheme(),
      _boundaryTimer: null,
      getScheduledTheme: getScheduledTheme,
      getActiveTheme: getActiveTheme,
      getAppliedTheme: getAppliedTheme,
      applyTheme: applyTheme,
      setManual: function(theme){
        try { localStorage.setItem('themeManual', theme); } catch(e) {}
        applyTheme(theme);
      },
      clearManualAndApplySchedule: function(){
        try {
          localStorage.removeItem('themeManual');
        } catch(e) {}
        var scheduled = getScheduledTheme();
        this._lastScheduledTheme = scheduled;
        applyTheme(scheduled);
      },
      syncTheme: function(){
        var scheduled = getScheduledTheme();
        var changed = false;
        try {
          var manual = localStorage.getItem('themeManual');
          var hasManual = (manual === 'dark' || manual === 'light');
          if (this._lastScheduledTheme !== scheduled) {
            this._lastScheduledTheme = scheduled;
            if (hasManual) {
              try { localStorage.removeItem('themeManual'); } catch(e) {}
            }
            if (applyTheme(scheduled)) changed = true;
          } else if (!hasManual && getAppliedTheme() !== scheduled) {
            if (applyTheme(scheduled)) changed = true;
          }
        } catch(e) {}
        return changed;
      },
      scheduleNextBoundary: function(){
        if (this._boundaryTimer) {
          clearTimeout(this._boundaryTimer);
          this._boundaryTimer = null;
        }
        var next = getNextBoundaryDate();
        if (!next) return;
        var ms = next.getTime() - Date.now();
        if (ms < 0) ms = 1000;
        if (ms > 2147483647) ms = 2147483647;
        var self = this;
        this._boundaryTimer = setTimeout(function(){
          self.syncTheme();
          self.scheduleNextBoundary();
        }, ms);
      }
    };
    applyTheme(getActiveTheme());
    window.AppTheme._lastScheduledTheme = getScheduledTheme();
    window.AppTheme.scheduleNextBoundary();
    document.addEventListener('visibilitychange', function(){
      if (!document.hidden && window.AppTheme) window.AppTheme.syncTheme();
    });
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
