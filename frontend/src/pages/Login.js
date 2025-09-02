import React, {useState} from 'react';
export default function Login({onLogin}){
  const [email,setEmail]=useState(''), [password,setPassword]=useState(''), [err,setErr]=useState('');
  const submit=async e=>{
    e.preventDefault();
    setErr('');
    const res = await fetch('/api/auth?action=login', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({email,password})});
    const j = await res.json();
    if (res.ok){ onLogin(j.token); } else { setErr(j.error || 'error'); }
  };
  return (
    <form onSubmit={submit}>
      <h3>Login</h3>
      {err && <div style={{color:'red'}}>{err}</div>}
      <div><input placeholder='email' value={email} onChange={e=>setEmail(e.target.value)} /></div>
      <div><input placeholder='password' type='password' value={password} onChange={e=>setPassword(e.target.value)} /></div>
      <button type='submit'>Login</button>
    </form>
  );
}
