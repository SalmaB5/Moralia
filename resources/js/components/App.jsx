// resources/js/components/App.jsx
import React, { useEffect, useState } from 'react';
import axios from 'axios';

export default function App() {
  const [estPret, setEstPret] = useState(false);
  const [data, setData] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    // Simule le chargement pendant 2 secondes
    const timer = setTimeout(() => {
      // Exemple de requête API avec Axios
      axios.get('/api/data-endpoint')
        .then(response => {
          setData(response.data);
          setEstPret(true);
        })
        .catch(err => {
          setError(err.message);
          setEstPret(true); // On montre quand même l'interface même en cas d'erreur
        });
    }, 2000);

    return () => clearTimeout(timer);
  }, []);

  if (!estPret) {
    return (
      <div style={{
        backgroundColor: "black",
        color: '#FFFFFF',
        height: '100vh',
        display: 'flex',
        flexDirection: 'column',
        alignItems: 'center',
        justifyContent: 'center',
        fontFamily: 'Arial, sans-serif'
      }}>
        <div className="spinner" style={{
          border: '6px solid #D9D9D9',
          borderTop: '6px solid #B075C2',
          borderRadius: '50%',
          width: '40px',
          height: '40px',
          animation: 'spin 1s linear infinite',
          marginBottom: '1px'
        }}></div>

        <p style={{ fontSize: '1.5rem' }}>Chargement en cours...</p>

        <style>{`
          @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
          }
        `}</style>
      </div>
    );
  }

  return (
    <div style={{
      backgroundColor: '#FFFFFF',
      color: '#2E003E',
      textAlign: 'center',
      paddingTop: '5rem',
      height: '100vh'
    }}>
      {error ? (
        <div style={{ color: 'red' }}>
          Erreur: {error}
        </div>
      ) : (
        <div>
          <h1>Contenu chargé</h1>
          {data && (
            <pre>{JSON.stringify(data, null, 2)}</pre>
          )}
        </div>
      )}
    </div>
  );
}