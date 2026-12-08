
#!/bin/bash

cd /var/www/html/rail_madad/ai_service
env -u PORT python3 app.py &

cd /var/www/html/rail_madad/backend
env -u PORT node server.js &

apache2-foreground
