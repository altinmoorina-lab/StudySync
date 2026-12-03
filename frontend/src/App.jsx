import { useState, useEffect } from 'react'
import { BrowserRouter, Routes, Route, Link, useLocation } from 'react-router-dom'
import './index.css'

// ==========================================
// THE SIDEBAR COMPONENT
// ==========================================
function Sidebar() {
    const location = useLocation();
    const path = location.pathname;

    return (
        <nav className="sidebar">
            <h1>𝕊𝕥𝕦𝕕𝕪𝕊𝕪𝕟𝕔</h1>
            <Link to="/" className={path === '/' ? 'active' : ''}><span className="icon">🏠</span> Dashboard</Link>
            <Link to="/courses" className={path === '/courses' ? 'active' : ''}><span className="icon">📚</span> My Courses</Link>
            <Link to="/assignments" className={path === '/assignments' ? 'active' : ''}><span className="icon">📝</span> Assignments</Link>
            <Link to="/grades" className={path === '/grades' ? 'active' : ''}><span className="icon">📊</span> Grades</Link>
            <Link to="/calendar" className={path === '/calendar' ? 'active' : ''}><span className="icon">📅</span> Calendar</Link>
            <Link to="/messages" className={path === '/messages' ? 'active' : ''}><span className="icon">📨</span> Messages</Link>
            <Link to="/fabrika" className={path === '/fabrika' ? 'active' : ''}><span className="icon">🏭</span> Fabrika (CRUD)</Link>
            <Link to="/settings" className={path === '/settings' ? 'active' : ''}><span className="icon">⚙️</span> Settings</Link>
        </nav>
    )
}

// ==========================================
// THE DASHBOARD PAGE (Placeholder)
// ==========================================
function Dashboard() {
    return (
        <div className="card">
            <h3>Welcome back!</h3>
            <p>This is the React version of the Dashboard. Click "Fabrika (CRUD)" on the left to see your working database page.</p>
        </div>
    )
}

// ==========================================
// THE FABRIKA CRUD PAGE
// ==========================================
function Fabrika() {
    const [fabrikat, setFabrikat] = useState([])

    // Form State
    const [editId, setEditId] = useState(null)
    const [emri, setEmri] = useState('')
    const [lokacioni, setLokacioni] = useState('')

    // The link to the PHP API
    const API_URL = 'http://localhost/studyysync/api.php'

    // LOAD DATA FROM PHP
    const loadData = async () => {
        try {
            const res = await fetch(`${API_URL}?action=fetch`)
            const data = await res.json()
            if (Array.isArray(data)) setFabrikat(data)
        } catch (err) {
            console.error("Failed to fetch factories", err)
        }
    }

    // Load exactly once when the page opens
    useEffect(() => {
        loadData()
    }, [])

    // INIT TABLE (Opsionale)
    const initTable = async () => {
        await fetch(`${API_URL}?action=init`)
        alert("Tabela u krijua në Databazë!")
        loadData()
    }

    // CREATE OR UPDATE 
    const handleSubmit = async (e) => {
        e.preventDefault()
        if (!emri || !lokacioni) {
            alert("Ju lutem plotesoni fushat!")
            return
        }

        try {
            const res = await fetch(`${API_URL}?action=save`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: editId,
                    emri_fabrikes: emri,
                    lokacioni: lokacioni
                })
            })
            const data = await res.json()
            if (data.success) {
                setEditId(null)
                setEmri('')
                setLokacioni('')
                loadData()
            } else {
                alert(data.error)
            }
        } catch (err) {
            console.error(err)
        }
    }

    // PREPARE UPDATE (Clicking 'Ndrysho')
    const handleEdit = (fabrika) => {
        setEditId(fabrika.id)
        setEmri(fabrika.emri_fabrikes)
        setLokacioni(fabrika.lokacioni)
    }

    // DELETE
    const handleDelete = async (id) => {
        if (!window.confirm("A jeni të sigurt që dëshironi ta fshini?")) return

        try {
            const res = await fetch(`${API_URL}?action=delete`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            const data = await res.json()
            if (data.success) loadData()
        } catch (err) {
            console.error(err)
        }
    }

    return (
        <>
            <div className="card">
                <h3>Detyra: Entiteti Fabrika (Krijo/Përditëso)</h3>

                <form className="form-group" onSubmit={handleSubmit}>
                    <input
                        type="text"
                        placeholder="Emri i Fabrikës (p.sh. Fabrika A)"
                        value={emri}
                        onChange={(e) => setEmri(e.target.value)}
                        required
                    />
                    <input
                        type="text"
                        placeholder="Lokacioni (p.sh. Prishtinë)"
                        value={lokacioni}
                        onChange={(e) => setLokacioni(e.target.value)}
                        required
                    />
                    <button type="submit">{editId ? "Përditëso" : "Shto"}</button>
                </form>

                <button
                    type="button"
                    onClick={initTable}
                    style={{ background: '#2ecc71', marginTop: '10px', fontSize: '0.8em', padding: '5px 10px' }}
                >
                    Krijo Tabelën (Opsionale)
                </button>
            </div>

            <div className="card">
                <h3>Lista (Lexo, Fshij)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Emri Fabrikës</th>
                            <th>Lokacioni</th>
                            <th>Aksionet</th>
                        </tr>
                    </thead>
                    <tbody>
                        {fabrikat.length === 0 ? (
                            <tr><td colSpan="3">Nuk u gjet asnjë rekord.</td></tr>
                        ) : (
                            fabrikat.map(f => (
                                <tr key={f.id}>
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
        </>
    )
}

// ==========================================
// MAIN APP COMPONENT (Wraps everything)
// ==========================================
function App() {
    const [darkMode, setDarkMode] = useState(true)

    const toggleMode = () => {
        if (darkMode) {
            document.body.classList.add('light-mode')
        } else {
            document.body.classList.remove('light-mode')
        }
        setDarkMode(!darkMode)
    }

    return (
        <BrowserRouter>
            <div className="container">

                {/* Navigation is drawn here ONCE, no matter what page we show */}
                <Sidebar />

                {/* the Router instantly changes the <main> block based on the URL */}
                <main className="main">
                    <Routes>
                        <Route path="/" element={<Dashboard />} />
                        <Route path="/fabrika" element={<Fabrika />} />
                        {/* If user clicks any other link for now, show Dashboard */}
                        <Route path="*" element={<Dashboard />} />
                    </Routes>
                </main>

                <div id="mode-icon" onClick={toggleMode}>
                    {darkMode ? '🌙' : '☀️'}
                </div>
            </div>
        </BrowserRouter>
    )
}

export default App
