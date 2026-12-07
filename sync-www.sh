#!/bin/sh
PATH=/usr/bin

rsync -avP --delete --exclude '.git/' /home/mbc/projects/ln12/ /var/www/html/limsn

