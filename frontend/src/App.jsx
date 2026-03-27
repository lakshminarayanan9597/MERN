import { useMemo, useState } from 'react';

const API = 'http://localhost:8080';

const emptyRegister = { email: '', first_name: '', last_name: '', password: '' };
const emptyTeacher = {
  email: '',
  first_name: '',
  last_name: '',
  password: '',
  university_name: '',
  gender: '',
  year_joined: ''
};

async function api(path, method = 'GET', body = null, token = '') {
  const response = await fetch(`${API}${path}`, {
    method,
    headers: {
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {})
    },
    body: body ? JSON.stringify(body) : undefined
  });

  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.message || 'Request failed');
  }
  return data;
}

export default function App() {
  const [token, setToken] = useState(localStorage.getItem('token') || '');
  const [activeTab, setActiveTab] = useState('auth');
  const [registerForm, setRegisterForm] = useState(emptyRegister);
  const [loginForm, setLoginForm] = useState({ email: '', password: '' });
  const [teacherForm, setTeacherForm] = useState(emptyTeacher);
  const [teachers, setTeachers] = useState([]);
  const [profile, setProfile] = useState(null);
  const [message, setMessage] = useState('');

  const authenticated = useMemo(() => token.length > 0, [token]);

  const updateForm = (setter) => (event) => {
    setter((curr) => ({ ...curr, [event.target.name]: event.target.value }));
  };

  const onRegister = async (event) => {
    event.preventDefault();
    try {
      const data = await api('/api/register', 'POST', registerForm);
      localStorage.setItem('token', data.token);
      setToken(data.token);
      setRegisterForm(emptyRegister);
      setMessage('Register successful.');
    } catch (error) {
      setMessage(error.message);
    }
  };

  const onLogin = async (event) => {
    event.preventDefault();
    try {
      const data = await api('/api/login', 'POST', loginForm);
      localStorage.setItem('token', data.token);
      setToken(data.token);
      setMessage('Login successful.');
    } catch (error) {
      setMessage(error.message);
    }
  };

  const loadTeachers = async () => {
    try {
      const data = await api('/api/teachers', 'GET', null, token);
      setTeachers(data.data || []);
      setMessage('Teacher list loaded.');
    } catch (error) {
      setMessage(error.message);
    }
  };

  const loadProfile = async () => {
    try {
      const data = await api('/api/profile', 'GET', null, token);
      setProfile(data.data);
      setMessage('Profile loaded.');
    } catch (error) {
      setMessage(error.message);
    }
  };

  const onCreateTeacher = async (event) => {
    event.preventDefault();
    try {
      await api('/api/teachers', 'POST', teacherForm, token);
      setTeacherForm(emptyTeacher);
      setMessage('Teacher/user inserted into both tables.');
      loadTeachers();
    } catch (error) {
      setMessage(error.message);
    }
  };

  const onLogout = () => {
    localStorage.removeItem('token');
    setToken('');
    setProfile(null);
    setTeachers([]);
    setMessage('Logged out.');
  };

  return (
    <main className="container">
      <h1>CodeIgniter Auth + Teachers Demo</h1>
      <p className="message">{message}</p>

      <div className="tabs">
        <button onClick={() => setActiveTab('auth')}>Auth</button>
        <button onClick={() => setActiveTab('teachers')}>Teachers</button>
        <button onClick={() => setActiveTab('profile')}>Profile</button>
      </div>

      {activeTab === 'auth' && (
        <section className="card-grid">
          <form className="card" onSubmit={onRegister}>
            <h2>Register</h2>
            {['email', 'first_name', 'last_name', 'password'].map((field) => (
              <input
                key={field}
                type={field === 'password' ? 'password' : 'text'}
                name={field}
                placeholder={field}
                value={registerForm[field]}
                onChange={updateForm(setRegisterForm)}
              />
            ))}
            <button type="submit">Register</button>
          </form>

          <form className="card" onSubmit={onLogin}>
            <h2>Login</h2>
            <input name="email" placeholder="email" value={loginForm.email} onChange={updateForm(setLoginForm)} />
            <input
              name="password"
              type="password"
              placeholder="password"
              value={loginForm.password}
              onChange={updateForm(setLoginForm)}
            />
            <button type="submit">Login</button>
            {authenticated && <button onClick={onLogout} type="button">Logout</button>}
          </form>
        </section>
      )}

      {activeTab === 'teachers' && (
        <section className="card-grid">
          <form className="card" onSubmit={onCreateTeacher}>
            <h2>Create Teacher + User</h2>
            {Object.keys(emptyTeacher).map((field) => (
              <input
                key={field}
                type={field === 'password' ? 'password' : field === 'year_joined' ? 'number' : 'text'}
                name={field}
                placeholder={field}
                value={teacherForm[field]}
                onChange={updateForm(setTeacherForm)}
              />
            ))}
            <button type="submit" disabled={!authenticated}>Create</button>
          </form>

          <div className="card">
            <h2>Teacher Table</h2>
            <button onClick={loadTeachers} disabled={!authenticated}>Reload</button>
            <pre>{JSON.stringify(teachers, null, 2)}</pre>
          </div>
        </section>
      )}

      {activeTab === 'profile' && (
        <section className="card-grid">
          <div className="card">
            <h2>My Profile</h2>
            <button onClick={loadProfile} disabled={!authenticated}>Load profile</button>
            <pre>{JSON.stringify(profile, null, 2)}</pre>
          </div>
        </section>
      )}
    </main>
  );
}
