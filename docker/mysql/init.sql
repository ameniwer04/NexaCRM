-- PostgreSQL init
\c nexacrm;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO nexacrm_user;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO nexacrm_user;
