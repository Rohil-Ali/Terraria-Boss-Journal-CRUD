import React, { useEffect, useState } from "react";
import { createRoot } from "react-dom/client";

// stat card
function StatCard({ label, value }) {
  return (
    <div className="stat-card">
      <p className="stat-label">{label}</p>
      <p className="stat-value">{value}</p>
    </div>
  );
}

// favourite card
function FavouriteCard({ boss }) {
  return (
    <a href={`/bosses/${boss.id}`} className="fav-card">
      {/* Dark overlay on hover */}
      <div className="fav-content"> 
        <p className="fav-name">
            {boss.boss_name}
        </p>
      </div>
    </a>
  );
}

// main dashboard component
function Dashboard({ stats, favourites }) {
  const [progress, setProgress] = useState(0);

  // progress bar animation
  useEffect(() => {
    let start = 0;
    if (stats.completion <= 0) return;

    const interval = setInterval(() => {
      start += 1;
      setProgress(start);
      if (start >= stats.completion) clearInterval(interval);
    }, 15);
    return () => clearInterval(interval);
  }, [stats.completion]);

  const getBarColorClass = (p) => {
      if (p < 30) return 'bar-red';
      if (p < 70) return 'bar-yellow';
      return 'bar-green';
  };

  return (
    <div className="dashboard-wrapper">
      
      <h1>Dashboard</h1>

      {/* stats row */}
      <div className="stats-grid">
        <StatCard label="Total Bosses" value={stats.total} />
        <StatCard label="Defeated" value={stats.defeated} />
        <StatCard label="Remaining" value={stats.total - stats.defeated} />
      </div>

      {/* progress section */}
      <div className="progress-panel">
        <div className="progress-info">
            <p className="progress-label">Journal Completion</p>
            <p className="progress-percent">{progress}%</p>
        </div>

        <div className="progress-track">
          <div 
            className={`progress-fill ${getBarColorClass(progress)}`} 
            style={{ width: `${progress}%` }}
          >
             <div className="progress-shine"></div>
          </div>
        </div>
      </div>

      {/* favourites section */}
      <div className="favourites-section">
        <div className="favourites-header-container">
             <div className="header-line"></div>
             <h2 className="favourites-title">Top Favourites</h2>
             <div className="header-line"></div>
        </div>

        {favourites.length === 0 ? (
          <div className="fav-empty-state">
            <p className="fav-empty-text">Your journal is empty!</p>
          </div>
        ) : (
          <div className="fav-grid">
            {favourites.map((boss) => (
              <FavouriteCard key={boss.id} boss={boss} />
            ))}
          </div>
        )}
      </div>
    </div>
  );
}

function mountDashboard() {
    const root = document.getElementById("dashboard-root");

    if (!root) return;

    if (root._reactRootContainer) return;

    try {
        const stats = JSON.parse(root.dataset.stats);
        const favourites = JSON.parse(root.dataset.favourites);

        createRoot(root).render(
            <React.StrictMode>
                <Dashboard stats={stats} favourites={favourites} />
            </React.StrictMode>
        );
    } catch (error) {
        console.error("Failed to mount React Dashboard:", error);
    }
}

mountDashboard();

document.addEventListener('turbo:load', mountDashboard);
document.addEventListener('turbolinks:load', mountDashboard);