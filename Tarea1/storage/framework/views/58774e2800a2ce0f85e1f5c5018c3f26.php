<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Biblioteca'); ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+Pro:wght@400;600;700&display=swap');
 
        * { margin: 0; padding: 0; box-sizing: border-box; }
 
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: #f4f1eb;
            color: #2c2c2c;
            min-height: 100vh;
        }
 
        nav {
            background: #1a1a2e;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            height: 64px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.15);
        }
 
        nav .logo {
            font-family: 'Libre Baskerville', serif;
            color: #e8c547;
            font-size: 1.4rem;
            font-weight: 700;
            margin-right: 3rem;
            text-decoration: none;
        }
 
        nav a {
            color: #ccc;
            text-decoration: none;
            padding: 0.5rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.2s;
        }
 
        nav a:hover, nav a.active {
            color: #fff;
            background: rgba(232, 197, 71, 0.15);
        }
 
        .container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
 
        h1 {
            font-family: 'Libre Baskerville', serif;
            font-size: 2rem;
            color: #1a1a2e;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #e8c547;
        }
 
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
 
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid #e8c547;
            transition: transform 0.2s, box-shadow 0.2s;
        }
 
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
 
        .card h2 {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.15rem;
            color: #1a1a2e;
            margin-bottom: 0.6rem;
        }
 
        .card h2 a {
            color: #1a1a2e;
            text-decoration: none;
        }
 
        .card h2 a:hover {
            color: #b8941e;
        }
 
        .card p {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
            margin-bottom: 0.3rem;
        }
 
        .card .meta {
            display: inline-block;
            background: #1a1a2e;
            color: #e8c547;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 3px;
            margin-top: 0.5rem;
        }
 
        /* vista más detallada */
        .detail {
            background: #fff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            max-width: 700px;
        }
 
        .detail h1 {
            font-size: 1.8rem;
            border-bottom: none;
            margin-bottom: 0.5rem;
        }
 
        .detail .subtitle {
            color: #888;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }
 
        .detail table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }
 
        .detail table th {
            text-align: left;
            padding: 0.6rem 1rem;
            background: #f4f1eb;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #1a1a2e;
            border-bottom: 2px solid #e8c547;
        }
 
        .detail table td {
            padding: 0.6rem 1rem;
            border-bottom: 1px solid #eee;
            font-size: 0.95rem;
        }
 
        .detail a.link {
            color: #1a1a2e;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 2px solid #e8c547;
            transition: color 0.2s;
        }
 
        .detail a.link:hover {
            color: #b8941e;
        }
 
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #1a1a2e;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
 
        .back-link:hover { color: #b8941e; }
 
        .section-title {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.1rem;
            color: #1a1a2e;
            margin: 1.5rem 0 0.8rem;
        }
 
        ul.book-list {
            list-style: none;
            padding: 0;
        }
 
        ul.book-list li {
            padding: 0.4rem 0;
        }
 
        ul.book-list li a {
            color: #1a1a2e;
            text-decoration: none;
            font-weight: 600;
            border-bottom: 2px solid #e8c547;
        }
 
        ul.book-list li a:hover {
            color: #b8941e;
        }
    </style>
</head>
<body>
    <nav>
        <a href="/books" class="logo">Biblioteca</a>
        <a href="/books">Libros</a>
        <a href="/authors">Autores</a>
        <a href="/publishers">Editoriales</a>
    </nav>
    <div class="container">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Tarea1\resources\views/layouts/app.blade.php ENDPATH**/ ?>