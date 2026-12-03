<?php
// messages.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Messages - StudySync</title>

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
  body, html {
    margin: 0; padding: 0;
    font-family: Arial, sans-serif;
    background: #0a0f1a; color: #ddd;
    transition: background 0.5s, color 0.5s;
  }
  body.light-mode { background: #f5f5f5; color: #333; }
  .container { display: flex; min-height: 100vh; }

  .sidebar {
    background: #131a28; width: 240px;
    padding: 40px 20px 20px 20px;
    display: flex; flex-direction: column; gap: 20px;
  }
  .sidebar h1 { color: #6ca0dc; margin-bottom: 30px; font-size: 1.8em; }
  .sidebar a { color: #ccc; text-decoration: none; padding: 10px; border-radius: 5px; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
  .sidebar a:hover { background: #1a2236; color: #fff; transform: translateX(5px); }
  .sidebar a.active { background:#1a2236; color:#fff; }
  .sidebar a .icon { font-size: 1.5em; }

  .main { flex: 1; padding: 30px; display: flex; flex-direction: column; gap: 20px; }

  .search-container { position: relative; margin-bottom: 20px; }
  .search-container input {
    width: 100%; padding: 12px 15px; border-radius: 8px; border: none; font-size: 1em; box-sizing:border-box;
    background: #1d2640; color: #ddd;
  }
  body.light-mode .search-container input { background: #eee; color: #222; }
  .search-results {
    position: absolute; top: 45px; width: 100%;
    background: #1d2640; border-radius: 8px; overflow: hidden;
    max-height: 200px; z-index: 10;
  }
  .search-results div { padding: 10px; cursor: pointer; transition: background 0.2s; }
  .search-results div:hover { background: #162040; }
  body.light-mode .search-results { background: #fff; color: #222; }
  body.light-mode .search-results div:hover { background: #ccc; }

  .chat-card {
    display: flex; flex-direction: column; gap: 10px;
    background: #1d2640; padding: 20px; border-radius: 8px;
  }
  body.light-mode .chat-card { background: #fff; color: #222; }
  .chat-header { font-weight: bold; font-size: 1.2em; margin-bottom: 10px; color: #6ca0dc; }
  .chat-messages { max-height: 300px; overflow-y: auto; display: flex; flex-direction: column; gap: 5px; }
  .message { padding: 8px 12px; border-radius: 6px; background: #0f1a30; color: #ddd; }
  .message.you { background: #6ca0dc; color: #fff; align-self: flex-end; }
  body.light-mode .message { background: #eee; color: #222; }
  body.light-mode .message.you { background: #6ca0dc; color: #fff; }

  .new-message-container { display: flex; gap: 10px; margin-top: 10px; }
  .new-message-container input { flex: 1; padding: 10px; border-radius: 6px; border: none; background:#131a28; color:#ddd; }
  body.light-mode .new-message-container input { background:#eee; color:#222; }
  .new-message-container button { padding: 10px 15px; border-radius: 6px; border: none; background: #6ca0dc; color: #fff; cursor: pointer; }

  #mode-icon { position: fixed; bottom: 20px; left: 20px; font-size: 2em; cursor: pointer; z-index: 100; }
  #mode-icon:hover { transform: scale(1.2); }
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
    <a href="calendar.php"><span class="icon">📅</span> Calendar</a>
    <a href="messages.php" class="active"><span class="icon">📨</span> Messages</a>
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
</script>
<script type="text/babel">
const { useState, useRef, useEffect } = React;

const STUDENTS = ["alice@example.com","bob@example.com","charlie@example.com","dave@example.com"];

function MessagesPage() {
  const [query, setQuery] = useState('');
  const [activeChat, setActiveChat] = useState(null);
  const [messages, setMessages] = useState([]);
  const [msgInput, setMsgInput] = useState('');
  const chatEndRef = useRef(null);

  const matches = query ? STUDENTS.filter(s => s.toLowerCase().includes(query.toLowerCase())) : [];

  function openChat(email) {
    setActiveChat(email);
    setMessages([]);
    setQuery('');
  }

  function sendMessage() {
    const msg = msgInput.trim();
    if(!msg) return;
    setMessages(prev => [...prev, msg]);
    setMsgInput('');
  }

  function handleKeyDown(e) {
    if(e.key === 'Enter') sendMessage();
  }

  useEffect(() => {
    if(chatEndRef.current) chatEndRef.current.scrollIntoView({behavior:'smooth'});
  }, [messages]);

  return (
    <main className="main">
      <div className="search-container">
        <input
          type="text"
          placeholder="Search student by email..."
          value={query}
          onChange={e=>setQuery(e.target.value)}
        />
        {matches.length > 0 && (
          <div className="search-results">
            {matches.map(email => (
              <div key={email} onClick={()=>openChat(email)}>{email}</div>
            ))}
          </div>
        )}
      </div>

      {activeChat && (
        <div className="chat-card">
          <div className="chat-header">{activeChat}</div>
          <div className="chat-messages">
            {messages.map((msg, i) => (
              <div key={i} className="message you">{msg}</div>
            ))}
            <div ref={chatEndRef} />
          </div>
          <div className="new-message-container">
            <input
              type="text"
              placeholder="Type a message..."
              value={msgInput}
              onChange={e=>setMsgInput(e.target.value)}
              onKeyDown={handleKeyDown}
            />
            <button onClick={sendMessage}>Send</button>
          </div>
        </div>
      )}
    </main>
  );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<MessagesPage />);
</script>
</body>
</html>
