#!/bin/sh
set -eu
cd "$(dirname "$0")"
mkdir -p dist
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
mkdir "$tmp/plandalf"
cp -R *.php paquet.xml plandalf.png lang modeles prive formulaires README.md CHANGELOG.md LICENSE "$tmp/plandalf"
out="$PWD/dist/plandalf-1.0.0.zip"
rm -f "$out"
(cd "$tmp"; zip -qr "$out" plandalf)
