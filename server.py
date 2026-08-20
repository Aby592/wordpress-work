import http.server
import socketserver
import os
import mimetypes

PORT = 8000

class GzipCacheHandler(http.server.SimpleHTTPRequestHandler):
    def end_headers(self):
        self.send_header('Cache-Control', 'public, max-age=31536000')
        super().end_headers()

    def send_head(self):
        path = self.translate_path(self.path)
        f = None
        if os.path.isdir(path):
            parts = http.server.urllib.parse.urlsplit(self.path)
            if not parts.path.endswith('/'):
                # redirect browser - doing basically what apache does
                self.send_response(http.HTTPStatus.MOVED_PERMANENTLY)
                new_parts = (parts[0], parts[1], parts[2] + '/',
                             parts[3], parts[4])
                new_url = http.server.urllib.parse.urlunsplit(new_parts)
                self.send_header("Location", new_url)
                self.end_headers()
                return None
            for index in "index.html", "index.htm":
                index = os.path.join(path, index)
                if os.path.exists(index):
                    path = index
                    break
            else:
                return self.list_directory(path)

        ctype = self.guess_type(path)
        
        # Check if gzip version exists
        gzip_path = path + '.gz'
        serve_gzip = False
        if os.path.exists(gzip_path) and 'gzip' in self.headers.get('Accept-Encoding', ''):
            serve_gzip = True
            
        try:
            if serve_gzip:
                f = open(gzip_path, 'rb')
            else:
                f = open(path, 'rb')
        except OSError:
            self.send_error(http.HTTPStatus.NOT_FOUND, "File not found")
            return None

        try:
            fs = os.fstat(f.fileno())
            self.send_response(http.HTTPStatus.OK)
            self.send_header("Content-type", ctype)
            self.send_header("Content-Length", str(fs[6]))
            self.send_header("Last-Modified", self.date_time_string(fs.st_mtime))
            if serve_gzip:
                self.send_header("Content-Encoding", "gzip")
            self.end_headers()
            return f
        except:
            f.close()
            raise

with socketserver.TCPServer(("", PORT), GzipCacheHandler) as httpd:
    print("Serving at port", PORT)
    httpd.serve_forever()
