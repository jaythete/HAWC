import React, { useState } from 'react';
import Login from './pages/Login';
import Register from './pages/Register';
import Users from './pages/Users';
import Teachers from './pages/Teachers';

function App(){
  const [page,setPage] = useState('login');
  const [token,setToken] = useState(localStorage.getItem('token') || '');

  const logout = ()=>{ localStorage.removeItem('token'); setToken(''); setPage('login'); }

  return (
    <div style={{padding:20,fontFamily:'Arial,Helvetica,sans-serif'}}>
      <h2>Intern Task Demo</h2>
      <nav style={{marginBottom:10}}>
        {!token && <button onClick={()=>setPage('login')}>Login</button>}
        {!token && <button onClick={()=>setPage('register')}>Register</button>}
        {token && <>
          <button onClick={()=>setPage('users')}>Users</button>
          <button onClick={()=>setPage('teachers')}>Teachers</button>
          <button onClick={logout}>Logout</button>
        </>}
      </nav>
      <div>
        {page==='login' && <Login onLogin={(t)=>{ setToken(t); localStorage.setItem('token',t); setPage('users'); }} />}
        {page==='register' && <Register onRegister={(t)=>{ setToken(t); localStorage.setItem('token',t); setPage('users'); }} />}
        {page==='users' && <Users token={token} />}
        {page==='teachers' && <Teachers token={token} />}
      </div>
    </div>
  );
}

export default App;
