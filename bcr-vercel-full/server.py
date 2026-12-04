#!/usr/bin/env python3
"""Server local cho BCR Studio - chay: python3 server.py  ->  http://127.0.0.1:8080"""
import json
import os
import sys
from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer

ROOT = os.path.dirname(os.path.abspath(__file__))
SAMPLES = os.path.join(ROOT, 'samples')
API_MAP = {'baccarat': 'baccarat', 'betvip': 'betvip', 'sunwin': 'sunwin', 'lc79': 'lc79', 'hu': 'betvip'}


class Handler(SimpleHTTPRequestHandler):
    def __init__(self, *a, **kw):
        super().__init__(*a, directory=ROOT, **kw)

    def _json(self, obj, code=200):
        body = json.dumps(obj, ensure_ascii=False).encode()
        self.send_response(code)
        self.send_header('Content-Type', 'application/json; charset=utf-8')
        self.send_header('Content-Length', str(len(body)))
        self.send_header('Cache-Control', 'no-store')
        self.end_headers()
        self.wfile.write(body)

    def do_HEAD(self):
        path = self.path.split('?')[0]
        if path in ('/bcr', '/betvip', '/sunwin', '/lc79'):
            path = '/' + path.strip('/') + '/index.html' if path != '/bcr' else '/bcr.html'
        if self.translate_path(path) and os.path.isfile(self.translate_path(path)):
            self.send_response(200)
            self.send_header('Content-Length', str(os.path.getsize(self.translate_path(path))))
            self.end_headers()
        else:
            self.send_error(404)

    def do_GET(self):
        path = self.path.split('?')[0]
        if path.startswith('/api/'):
            name = path[5:].split('/')[0]
            f = os.path.join(SAMPLES, API_MAP.get(name, name) + '.json')
            if os.path.isfile(f):
                with open(f, 'r', encoding='utf-8') as fh:
                    return self._json(json.load(fh))
            return self._json({'success': False, 'code': 'NO_SAMPLE'}, 404)
        if path in ('/', '/index.html'):
            self.path = '/index.html'
        elif path == '/bcr':
            self.path = '/bcr.html'
        elif path.rstrip('/') in ('/betvip', '/sunwin', '/lc79'):
            self.path = path.rstrip('/') + '/index.html'
        return super().do_GET()

    def log_message(self, fmt, *args):
        pass


if __name__ == '__main__':
    port = int(sys.argv[1]) if len(sys.argv) > 1 else 8080
    print(f'http://127.0.0.1:{port}')
    ThreadingHTTPServer(('0.0.0.0', port), Handler).serve_forever()
