import React, { useEffect, useState } from "react";

function GetAllNotes() {
  const [notes, setNotes] = useState([]);
  const [loading, setLoading] = useState(true);

  const fetchNotes = () => {
    fetch("http://127.0.0.1:8000/api/notes")
      .then((res) => res.json())
      .then((data) => {
        setNotes(data.notes || []);
        setLoading(false);
      })
      .catch((err) => {
        console.error("Error fetching notes:", err);
        setLoading(false);
      });
  };

  useEffect(() => {
    fetchNotes();
  }, []);

  if (loading) return <p>Loading notes...</p>;

  return (
    <table style={{ width: "100%", borderCollapse: "collapse" }}>
      <thead>
        <tr style={{ backgroundColor: "#f2f2f2" }}>
          <th style={{ border: "1px solid #ddd", padding: "8px" }}>ID</th>
          <th style={{ border: "1px solid #ddd", padding: "8px" }}>Title</th>
          <th style={{ border: "1px solid #ddd", padding: "8px" }}>Content</th>
        </tr>
      </thead>
      <tbody>
        {notes.map((note) => (
          <tr key={note.id}>
            <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.id}</td>
            <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.title}</td>
            <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.content}</td>
          </tr>
        ))}
      </tbody>
    </table>
  );
}

export default GetAllNotes;
