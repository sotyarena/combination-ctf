#!/bin/bash

echo "[+] Cleaning up old container..."
docker stop lfi-challenge 2>/dev/null
docker rm lfi-challenge 2>/dev/null

echo "[+] Pulling base image (ini akan memunculkan progress bar supaya tidak terlihat stuck)..."
docker pull php:7.4-apache

echo "[+] Building Docker Image..."
docker build -t ctf-lfi-chain .

echo "[+] Starting Container on Port 8003..."
docker run -d -p 8003:80 --name lfi-challenge ctf-lfi-chain

