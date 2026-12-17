HOW TO RUN (replace <username> with np03cs4a250082)

0. phpMyAdmin: run schema.sql once if your tables are missing.
1. Terminal 1 (keep open):
   ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.heraldcollege.edu.np
2. Terminal 2, inside workshop-2:
   php -S localhost:8000      then open http://localhost:8000
3. Test: list, search, filter, page 2, add (with and without image, bad input),
   edit (keep image / replace image), delete.
4. Upload after every change:
   scp -P 50222 -r . <username>@fullstack.heraldcollege.edu.np:~/workshops/workshop/
5. Live site: https://fullstack-student.heraldcollege.edu.np/~<username>/workshops/workshop/
6. Blank page / 500? ssh in and run: tail ~/.sessions/php-error.log
