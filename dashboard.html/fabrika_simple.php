<?php
session_start();
$host = "localhost";
$dbname = "studysync_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Lidhja deshtoi: " . $e->getMessage());
}

$conn->exec("CREATE TABLE IF NOT EXISTS fabrika (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri_fabrikes VARCHAR(100) NOT NULL,
    lokacioni VARCHAR(100) NOT NULL
)");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabrika CRUD - StudySync</title>

    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body, html { margin:0; padding:0; font-family:'Inter',sans-serif; background:#0a0f1a; color:#ddd; min-height:100vh; }

        .page-wrapper { padding: 50px 40px; max-width: 1100px; margin: 0 auto; }

        h2 { color:#6ca0dc; font-size:2em; margin-bottom:8px; }
        .subtitle { color:#888; margin-bottom:30px; font-size:0.95em; }

        /* Form card */
        .form-card { background:#1d2640; border-radius:14px; padding:25px 30px; margin-bottom:30px; box-shadow:0 8px 20px rgba(0,0,0,0.4); }
        .form-card h3 { color:#6ca0dc; font-size:1.2em; margin:0 0 18px; }
        .form-row { display:flex; gap:12px; flex-wrap:wrap; align-items:center; }
        input[type="text"] { padding:12px 15px; border-radius:8px; font-size:1em; border:none; background:#131a28; color:#fff; flex:1; min-width:180px; outline:none; transition:0.2s; }
        input[type="text"]:focus { box-shadow: 0 0 0 2px #6ca0dc; }
        .btn { padding:12px 22px; border:none; border-radius:8px; cursor:pointer; font-weight:bold; font-size:1em; transition:0.3s; }
        .btn-primary { background:#6ca0dc; color:#fff; }
        .btn-primary:hover { background:#5b8ac4; transform:translateY(-1px); }
        .btn-cancel { background:#2c3e50; color:#aaa; }
        .btn-cancel:hover { background:#3d5166; }

        /* Big table */
        .table-card { background:#1d2640; border-radius:14px; overflow:hidden; box-shadow:0 8px 30px rgba(0,0,0,0.5); }
        table { width:100%; border-collapse: collapse; font-size:1.05em; }
        thead { background:#162d6f; }
        th { padding:18px 22px; text-align:left; color:#aac8f5; font-size:1em; letter-spacing:0.05em; text-transform:uppercase; font-size:0.88em; }
        td { padding:16px 22px; border-bottom:1px solid rgba(255,255,255,0.06); color:#ddd; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.2s; }
        tbody tr:hover { background: rgba(108,160,220,0.09); }

        .btn-edit { background:#f39c12; margin-right:8px; padding:8px 16px; border-radius:6px; color:white; border:none; cursor:pointer; font-size:0.9em; font-weight:bold; transition:0.3s; }
        .btn-edit:hover { background:#d68910; }
        .btn-delete { background:#e74c3c; padding:8px 16px; border-radius:6px; color:white; border:none; cursor:pointer; font-size:0.9em; font-weight:bold; transition:0.3s; }
        .btn-delete:hover { background:#c0392b; }

        .empty-row td { text-align:center; color:#666; padding:40px; font-size:1em; }
    </style>
</head>
<body>
<div id="root"></div>

<script type="text/babel">
const { useState, useEffect } = React;

function FabrikaApp() {
    const [fabrikat, setFabrikat] = useState([]);
    const [id, setId] = useState('');
    const [emriFabrikes, setEmriFabrikes] = useState('');
    const [lokacioni, setLokacioni] = useState('');

    useEffect(() => { fetchData(); }, []);

    const fetchData = async () => {
        try {
            const res = await fetch('api_fabrika.php');
            const data = await res.json();
            if (Array.isArray(data)) setFabrikat(data);
        } catch(e) { console.error(e); }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (id) {
            await fetch('api_fabrika.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, emri_fabrikes: emriFabrikes, lokacioni })
            });
        } else {
            await fetch('api_fabrika.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ emri_fabrikes: emriFabrikes, lokacioni })
            });
        }
        setId(''); setEmriFabrikes(''); setLokacioni('');
        fetchData();
    };

    const handleEdit = (f) => {
        setId(f.id);
        setEmriFabrikes(f.emri_fabrikes);
        setLokacioni(f.lokacioni);
    };

    const handleDelete = async (deleteId) => {
        if (window.confirm('A jeni te sigurt qe deshironi ta fshini?')) {
            await fetch(`api_fabrika.php?id=${deleteId}`, { method: 'DELETE' });
            fetchData();
        }
    };

    const handleCancel = () => { setId(''); setEmriFabrikes(''); setLokacioni(''); };

    return (
        <div className="page-wrapper">
            <h2>🏭 Fabrika CRUD</h2>
            <p className="subtitle">Menaxhoni fabrikat — shtoni, ndryshoni ose fshini rekorde.</p>

            {/* Form Card */}
            <div className="form-card">
                <h3>{id ? "✏️ Përditëso Fabrikën" : "➕ Shto Fabrikë të Re"}</h3>
            <form onSubmit={handleSubmit} className="form-row">
                <input
                    type="text"
                    value={emriFabrikes}
                    onChange={e => setEmriFabrikes(e.target.value)}
                    placeholder="Emri i Fabrikës (p.sh. Fabrika A)"
                    required
                />
                <input
                    type="text"
                    value={lokacioni}
                    onChange={e => setLokacioni(e.target.value)}
                    placeholder="Lokacioni (p.sh. Prishtinë)"
                    required
                />
                <button type="submit" className="btn btn-primary">
                    {id ? "Përditëso" : "Shto"}
                </button>
                {id && (
                    <button type="button" onClick={handleCancel} className="btn btn-cancel">
                        Anulo
                    </button>
                )}
            </form>
            </div>

            {/* Big Table Card */}
            <div className="table-card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Emri Fabrikës</th>
                        <th>Lokacioni</th>
                        <th>Aksionet</th>
                    </tr>
                </thead>
                <tbody>
                    {fabrikat.length === 0 ? (
                        <tr className="empty-row"><td colSpan="4">Nuk u gjet asnjë rekord.</td></tr>
                    ) : (
                        fabrikat.map((f, i) => (
                            <tr key={f.id}>
                                <td>{i + 1}</td>
                                <td>{f.emri_fabrikes}</td>
                                <td>{f.lokacioni}</td>
                                <td>
                                    <button className="btn-edit" onClick={() => handleEdit(f)}>Ndrysho</button>
                                    <button className="btn-delete" onClick={() => handleDelete(f.id)}>Fshij</button>
                                </td>
                            </tr>
                        ))
                    )}
                </tbody>
            </table>
            </div>
        </div>
    );
}

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(<FabrikaApp />);
</script>
</body>
</html>
