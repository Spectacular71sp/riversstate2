# Rivers State Government - API Documentation

Complete API documentation for integrating the React frontend with the PHP admin backend.

## Base URL

```
http://localhost/api/
```

## Authentication

API endpoints are public and don't require authentication. Content is filtered by status (only active/published items are returned).

## Response Format

All responses are in JSON format:

```json
{
  "success": true,
  "message": "Success",
  "data": []
}
```

## Endpoints

### Projects API

#### Get All Projects
```
GET /api/projects.php?request=
```

**Query Parameters:**
- `category` (optional): Filter by category (infrastructure, education, healthcare, security)
- `featured` (optional): Get only featured projects (1 for true)

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "title": "Port Harcourt Road Rehabilitation",
      "description": "Complete rehabilitation of major roads...",
      "category": "infrastructure",
      "image": "filename.jpg",
      "featured": 1,
      "start_date": "2024-01-15",
      "completion_date": "2024-12-31"
    }
  ]
}
```

#### Get Single Project
```
GET /api/projects.php?request=123
```

**Response:** Single project object

**Example Usage:**
```javascript
// Get all infrastructure projects
fetch('/api/projects.php?request=&category=infrastructure')
  .then(res => res.json())
  .then(data => console.log(data.data));

// Get featured projects
fetch('/api/projects.php?request=&featured=1')
  .then(res => res.json())
  .then(data => console.log(data.data));
```

### News API

#### Get All News Articles
```
GET /api/news.php?request=
```

**Query Parameters:**
- `category` (optional): Filter by category (general, governance, projects, events)
- `featured` (optional): Get only featured articles (1 for true)
- `limit` (optional): Limit results (default: 10)

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "title": "Governor Announces New Infrastructure Initiative",
      "excerpt": "The Governor has announced...",
      "content": "Full article content...",
      "category": "governance",
      "featured_image": "filename.jpg",
      "featured": 1,
      "published_date": "2024-10-19 10:30:00"
    }
  ]
}
```

#### Get Single Article
```
GET /api/news.php?request=123
```

**Example Usage:**
```javascript
// Get latest 5 news articles
fetch('/api/news.php?request=&limit=5')
  .then(res => res.json())
  .then(data => console.log(data.data));

// Get featured news only
fetch('/api/news.php?request=&featured=1')
  .then(res => res.json())
  .then(data => console.log(data.data));
```

### Ministries API

#### Get All Ministries
```
GET /api/ministries.php?request=
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "name": "Ministry of Infrastructure",
      "description": "Responsible for infrastructure development...",
      "minister_name": "Dr. John Smith",
      "minister_image": "filename.jpg",
      "contact_email": "info@infrastructure.gov.ng",
      "contact_phone": "+234-1-xxx-xxxx",
      "office_address": "123 Government Road, Port Harcourt",
      "image": "filename.jpg"
    }
  ]
}
```

#### Get Single Ministry
```
GET /api/ministries.php?request=123
```

**Example Usage:**
```javascript
// Get all ministries
fetch('/api/ministries.php?request=')
  .then(res => res.json())
  .then(data => {
    data.data.forEach(ministry => {
      console.log(ministry.name, ministry.minister_name);
    });
  });
```

### Executives API

#### Get All Executives
```
GET /api/executives.php?request=
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "name": "Hon. Siminalayi Fubara",
      "position": "Governor",
      "biography": "Full biography...",
      "image": "filename.jpg",
      "email": "governor@riversstate.gov.ng",
      "phone": "+234-1-xxx-xxxx"
    }
  ]
}
```

#### Get Single Executive
```
GET /api/executives.php?request=123
```

**Example Usage:**
```javascript
// Get all executives
fetch('/api/executives.php?request=')
  .then(res => res.json())
  .then(data => {
    data.data.forEach(exec => {
      console.log(`${exec.name} - ${exec.position}`);
    });
  });
```

### Media Gallery API

#### Get All Media
```
GET /api/media-gallery.php?request=
```

**Query Parameters:**
- `category` (optional): Filter by category (projects, events, general)

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "title": "Infrastructure Project Site Visit",
      "description": "Photos from the site visit...",
      "image": "filename.jpg",
      "category": "projects"
    }
  ]
}
```

**Example Usage:**
```javascript
// Get all media
fetch('/api/media-gallery.php?request=')
  .then(res => res.json())
  .then(data => console.log(data.data));

// Get project photos only
fetch('/api/media-gallery.php?request=&category=projects')
  .then(res => res.json())
  .then(data => console.log(data.data));
```

### Pages API

#### Get All Pages
```
GET /api/pages.php?request=
```

**Response:**
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {
      "id": 1,
      "slug": "about",
      "title": "About Rivers State",
      "content": "Full page content...",
      "featured_image": "filename.jpg"
    }
  ]
}
```

#### Get Page by Slug
```
GET /api/pages.php?request=about
GET /api/pages.php?request=contact
GET /api/pages.php?request=services
```

**Response:** Single page object

**Example Usage:**
```javascript
// Get about page
fetch('/api/pages.php?request=about')
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      console.log(data.data.title);
      console.log(data.data.content);
    }
  });

// Get all pages
fetch('/api/pages.php?request=')
  .then(res => res.json())
  .then(data => {
    data.data.forEach(page => {
      console.log(`${page.title} (/${page.slug})`);
    });
  });
```

## Image URLs

All uploaded images are stored in the `/uploads/` directory with the following structure:

```
/uploads/
├── projects/{filename.jpg}
├── news/{filename.jpg}
├── ministries/{filename.jpg}
├── executives/{filename.jpg}
├── media/{filename.jpg}
└── pages/{filename.jpg}
```

**Example image URL:**
```
http://localhost/uploads/projects/sample-image.jpg
```

## React Integration Examples

### Fetch and Display Projects

```javascript
import { useState, useEffect } from 'react';

function ProjectsList() {
  const [projects, setProjects] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch('/api/projects.php?request=')
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          setProjects(data.data);
        }
        setLoading(false);
      })
      .catch(err => {
        console.error('Error fetching projects:', err);
        setLoading(false);
      });
  }, []);

  if (loading) return <div>Loading...</div>;

  return (
    <div className="projects-grid">
      {projects.map(project => (
        <div key={project.id} className="project-card">
          <img src={`/uploads/projects/${project.image}`} alt={project.title} />
          <h3>{project.title}</h3>
          <p>{project.description}</p>
          <span className="category">{project.category}</span>
        </div>
      ))}
    </div>
  );
}

export default ProjectsList;
```

### Fetch and Display News

```javascript
import { useState, useEffect } from 'react';

function LatestNews() {
  const [articles, setArticles] = useState([]);

  useEffect(() => {
    fetch('/api/news.php?request=&limit=5')
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          setArticles(data.data);
        }
      });
  }, []);

  return (
    <div className="news-list">
      {articles.map(article => (
        <article key={article.id}>
          <img src={`/uploads/news/${article.featured_image}`} alt={article.title} />
          <h2>{article.title}</h2>
          <p>{article.excerpt}</p>
          <time>{new Date(article.published_date).toLocaleDateString()}</time>
        </article>
      ))}
    </div>
  );
}

export default LatestNews;
```

### Fetch Dynamic Pages

```javascript
import { useState, useEffect } from 'react';
import { useParams } from 'react-router-dom';

function DynamicPage() {
  const { slug } = useParams();
  const [page, setPage] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch(`/api/pages.php?request=${slug}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          setPage(data.data);
        }
        setLoading(false);
      });
  }, [slug]);

  if (loading) return <div>Loading...</div>;
  if (!page) return <div>Page not found</div>;

  return (
    <div className="page-container">
      {page.featured_image && (
        <img src={`/uploads/pages/${page.featured_image}`} alt={page.title} />
      )}
      <h1>{page.title}</h1>
      <div dangerouslySetInnerHTML={{ __html: page.content }} />
    </div>
  );
}

export default DynamicPage;
```

## Error Handling

When API calls fail, the response will have `success: false`:

```json
{
  "success": false,
  "message": "Error: Project not found",
  "data": []
}
```

**Example error handling:**
```javascript
fetch('/api/projects.php?request=999')
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      console.log('Data:', data.data);
    } else {
      console.error('Error:', data.message);
    }
  });
```

## CORS

API endpoints have CORS enabled, so you can call them from any domain. If you need to restrict CORS, edit the headers in the API files.

## Performance Tips

1. **Cache API responses** in React state
2. **Use pagination** for large datasets
3. **Lazy load images** to improve performance
4. **Minimize API calls** by fetching data once on component mount
5. **Use conditional rendering** to avoid unnecessary data fetching

## Maintenance

The admin panel at `/admin/` is where you can:
- Add/edit/delete projects
- Manage news articles
- Add ministries and executives
- Upload media
- Create dynamic pages
- Configure site settings

All changes made in the admin panel are immediately reflected in the API responses.
