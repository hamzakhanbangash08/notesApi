import React, { useEffect, useState } from "react";

function App() {
  const [notes, setNotes] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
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
  }, []);

  return (
    <div style={{ padding: "20px", fontFamily: "Arial" }}>
      <h1>📒 Notes List</h1>

      {loading ? (
        <p>Loading notes...</p>
      ) : notes.length > 0 ? (
        <table
          style={{
            width: "100%",
            borderCollapse: "collapse",
            marginTop: "20px",
          }}
        >
          <thead>
            <tr style={{ backgroundColor: "#f2f2f2" }}>
              <th style={{ border: "1px solid #ddd", padding: "8px" }}>ID</th>
              <th style={{ border: "1px solid #ddd", padding: "8px" }}>Title</th>
              <th style={{ border: "1px solid #ddd", padding: "8px" }}>Content</th>
              <th style={{ border: "1px solid #ddd", padding: "8px" }}>Tags</th>
              <th style={{ border: "1px solid #ddd", padding: "8px" }}>Attachments</th>
            </tr>
          </thead>
          <tbody>
            {notes.map((note) => (
              <tr key={note.id}>
                <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.id}</td>
                <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.title}</td>
                <td style={{ border: "1px solid #ddd", padding: "8px" }}>{note.content}</td>
                <td style={{ border: "1px solid #ddd", padding: "8px" }}>
                  {note.tags && note.tags.length > 0
                    ? note.tags.map((tag) => tag.name).join(", ")
                    : "-"}
                </td>
                <td style={{ border: "1px solid #ddd", padding: "8px" }}>
                  {note.attachments && note.attachments.length > 0 ? (
                    <a
                      href={`http://127.0.0.1:8000/storage/${note.attachments[0].file_path}`}
                      target="_blank"
                      rel="noreferrer"
                    >
                      {note.attachments[0].file_type}
                    </a>
                  ) : (
                    "-"
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      ) : (
        <p>No notes available</p>
      )}
    </div>
  );
}

export default App;
