import React, { useEffect, useState } from "react";

export default function PostsList() {
  const [posts, setPosts] = useState([]);

useEffect(() => {
  fetch("/posts")
    .then(res => {
      if (!res.ok) throw new Error("Erreur API");
      return res.json();
    })
    .then(data => setPosts(data))
    .catch(err => console.error(err));
}, []);

  return (
    <div>
      <h2>Test posts liste </h2>
      {posts.map((post) => (
        <div key={post.id}>
          <h2>{post.name}</h2>
          <p>{post.description}</p>
        </div>
      ))}
    </div>
  );
}

