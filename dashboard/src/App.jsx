import React, { useState } from 'react';
import Login from './components/Login';
import DashboardLayout from './components/DashboardLayout';
import Overview from './components/Overview';
import Departments from './components/Departments';

function App() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [currentPage, setCurrentPage] = useState('overview');

  // Simple handle login simulation
  const handleLogin = (e) => {
    e.preventDefault();
    setIsLoggedIn(true);
  };

  if (!isLoggedIn) {
    return (
      <div onClick={() => setIsLoggedIn(true)}>
        <Login />
      </div>
    );
  }

  return (
    <DashboardLayout>
      <div className="flex flex-col space-y-4">
        <div className="flex space-x-2 mb-4 bg-slate-900/40 p-1 rounded-xl w-fit self-center border border-slate-800">
          <button
            onClick={() => setCurrentPage('overview')}
            className={`px-4 py-2 rounded-lg text-xs font-semibold transition-all ${currentPage === 'overview' ? 'bg-primary-600 text-white' : 'text-slate-500 hover:text-slate-300'}`}
          >
            Overview
          </button>
          <button
            onClick={() => setCurrentPage('departments')}
            className={`px-4 py-2 rounded-lg text-xs font-semibold transition-all ${currentPage === 'departments' ? 'bg-primary-600 text-white' : 'text-slate-500 hover:text-slate-300'}`}
          >
            Departments
          </button>
        </div>

        {currentPage === 'overview' ? <Overview /> : <Departments />}
      </div>
    </DashboardLayout>
  );
}

export default App;
