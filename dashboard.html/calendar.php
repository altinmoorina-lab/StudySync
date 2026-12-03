<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: studysync.php");
  exit;
}
include 'db.php';
$user_id = $_SESSION['user_id'];

// Fetch saved events for this user
$stmt = $conn->prepare("SELECT events_json FROM calendar WHERE user_id = ?");
$stmt->execute([$user_id]);
$eventsData = $stmt->fetch(PDO::FETCH_ASSOC);
$events = $eventsData ? $eventsData['events_json'] : '{}';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Calendar - StudySync</title>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
body, html { margin:0; padding:0; font-family: Arial,sans-serif; background:#0a0f1a; color:#ddd; transition:0.5s; }
body.light-mode { background:#f5f5f5; color:#333; }
.container { display:flex; min-height:100vh; }

.sidebar { background:#131a28; width:240px; padding:40px 20px; display:flex; flex-direction:column; gap:20px; }
.sidebar h1 { color:#6ca0dc; margin-bottom:30px; font-size:1.8em; }
.sidebar a { color:#ccc; text-decoration:none; padding:10px; border-radius:5px; display:flex; align-items:center; gap:10px; transition:0.3s; }
.sidebar a:hover { background:#1a2236; color:#fff; transform:translateX(5px); }
.sidebar a.active { background:#1a2236; color:#fff; }
.sidebar a .icon { font-size:1.5em; }

.main { flex:1; padding:30px; }
h2 { color:#6ca0dc; margin-bottom:15px; }

.month-nav { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
.month-nav button { padding:8px 12px; border-radius:5px; border:none; background:#1d2640; color:#fff; cursor:pointer; font-size:1em; transition:0.3s; }
.month-nav button:hover { background:#2a3655; }

.month-year { font-size:1.2em; }

#calendar-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:5px; }
.weekday { text-align:center; font-weight:bold; padding:8px 0; background:#1d2640; border-radius:8px; }

.day { background:#1d2640; padding:10px; border-radius:8px; min-height:80px; position:relative; cursor:pointer; display:flex; flex-direction:column; justify-content:flex-start; transition:0.3s; }
.day:hover { background:#2a3655; }
.day .date-num { position:absolute; top:5px; right:5px; font-size:0.8em; color:#bbb; }
.day textarea { width:100%; height:60px; background:transparent; border:none; color:#fff; resize:none; font-size:0.9em; padding-top:20px; outline:none; box-sizing:border-box; }

.assignment-day { background-color: rgba(255,165,0,0.3); }
.exam-day { background-color: rgba(255,0,0,0.3); }
.reminder-day { background-color: rgba(0,255,0,0.3); }

#mode-icon { position:fixed; bottom:20px; left:20px; font-size:2em; cursor:pointer; z-index:100; }
#mode-icon:hover { transform:scale(1.2); }
</style>
</head>
<body>
<div class="container">
<nav class="sidebar">
  <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
  <a href="dashboard.php"><span class="icon">🏠</span> Dashboard</a>
  <a href="student.php"><span class="icon">📚</span> My Courses</a>
  <a href="assignments.php"><span class="icon">📝</span> Assignments</a>
  <a href="grades.php"><span class="icon">📊</span> Grades</a>
  <a href="calendar.php" class="active"><span class="icon">📅</span> Calendar</a>
  <a href="messages.php"><span class="icon">📨</span> Messages</a>
  <a href="settings.php"><span class="icon">⚙️</span> Settings</a>
</nav>
<div id="root" style="flex:1;"></div>
</div>
<div id="mode-icon" onclick="toggleMode()">🌙</div>
<script>
function toggleMode() {
  document.body.classList.toggle('light-mode');
  document.getElementById('mode-icon').textContent = document.body.classList.contains('light-mode') ? '☀️' : '🌙';
}
window.initialEvents = <?php echo $events; ?>;
</script>
<script type="text/babel">
const { useState, useCallback } = React;

const MONTH_NAMES = ["January","February","March","April","May","June","July","August","September","October","November","December"];
const WEEKDAYS = ["M","T","W","T","F","S","S"];

function getDaysInMonth(month, year) { return new Date(year, month+1, 0).getDate(); }
function getFirstDay(month, year) {
  const d = new Date(year, month, 1).getDay();
  return d === 0 ? 6 : d - 1;
}

function CalendarPage() {
  const today = new Date();
  const [month, setMonth] = useState(today.getMonth());
  const [year, setYear] = useState(today.getFullYear());
  const [events, setEvents] = useState(window.initialEvents || {});

  function prevMonth() {
    if(month === 0) { setMonth(11); setYear(y=>y-1); }
    else setMonth(m=>m-1);
  }
  function nextMonth() {
    if(month === 11) { setMonth(0); setYear(y=>y+1); }
    else setMonth(m=>m+1);
  }

  function getDayClass(note) {
    if(!note) return 'day';
    if(note.startsWith('A:')) return 'day assignment-day';
    if(note.startsWith('E:')) return 'day exam-day';
    if(note.startsWith('R:')) return 'day reminder-day';
    return 'day';
  }

  function saveEvent(dayKey, value) {
    setEvents(prev => ({...prev, [dayKey]: value}));
    const xhr = new XMLHttpRequest();
    xhr.open('POST','calendar_action.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.send(`day=${encodeURIComponent(dayKey)}&note=${encodeURIComponent(value)}`);
  }

  const days = getDaysInMonth(month, year);
  const firstDay = getFirstDay(month, year);
  const empties = Array.from({length: firstDay});
  const dayNums = Array.from({length: days}, (_, i) => i+1);

  return (
    <main className="main">
      <h2>Interactive Calendar</h2>
      <div className="month-nav">
        <button onClick={prevMonth}>&lt; Previous</button>
        <div className="month-year">{MONTH_NAMES[month]} {year}</div>
        <button onClick={nextMonth}>Next &gt;</button>
      </div>
      <div id="calendar-grid">
        {WEEKDAYS.map((w,i)=><div key={i} className="weekday">{w}</div>)}
        {empties.map((_,i)=><div key={'e'+i}></div>)}
        {dayNums.map(d => {
          const dayKey = `${year}-${month+1}-${d}`;
          const note = events[dayKey] || '';
          return (
            <div key={d} className={getDayClass(note)}>
              <span className="date-num">{d}</span>
              <textarea
                placeholder="Add note..."
                defaultValue={note}
                onChange={e => saveEvent(dayKey, e.target.value)}
              />
            </div>
          );
        })}
      </div>
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<CalendarPage />);
</script>
</body>
</html>
