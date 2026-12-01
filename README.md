# Instructions

1. Remplir les deux variables en tête du fichier bdd.php
2. NE PLUS toucher aux fichiers bdd.php, utility.php


--> repondre a une route avant la fin de la seance, avoir une réponse.



echo 'alias pushland="python -v -m trace --trace /var/www/baraki/gestion serv ext/sftppy.py"' >> ~/.bashrc

echo 'alias pushland="python -v trace --trace \"/var/www/baraki/gestion serv ext/sftppy.py\""' >> ~/.bashrc && source ~/.bashrc


pushland commande


cd /var/www/baraki/info_shemas/src && docker build -t excalidraw-proxy:latest .


cat << 'EOF' > /var/www/baraki/info_shemas/docker-compose.yml
services:
  excalidraw:
    image: excalidraw-proxy:latest
    container_name: excalidraw
    ports:
      - "5000:80"
    restart: unless-stopped
    depends_on:
      - excalidraw-room
      - excalidraw-storage

  excalidraw-room:
    image: excalidraw/excalidraw-room:latest
    container_name: excalidraw-room
    ports:
      - "8080:80"
    restart: unless-stopped

  excalidraw-storage:
    image: kiliandeca/excalidraw-storage-backend:latest
    container_name: excalidraw-storage
    ports:
      - "8081:8080"
    environment:
      - STORAGE_URI=file:///data
    volumes:
      - ./saves:/data
    restart: unless-stopped
EOF
cd /var/www/baraki/info_shemas && docker compose up -d --force-recreate