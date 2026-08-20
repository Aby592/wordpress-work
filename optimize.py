import os
import gzip
import shutil
from PIL import Image

def optimize_images(directory):
    for root, dirs, files in os.walk(directory):
        for file in files:
            if file.lower().endswith(('.jpg', '.jpeg')):
                filepath = os.path.join(root, file)
                try:
                    img = Image.open(filepath)
                    max_size = (1920, 1920)
                    img.thumbnail(max_size, Image.Resampling.LANCZOS)
                    img.save(filepath, "JPEG", optimize=True, quality=65)
                    print(f"Optimized {filepath}")
                except Exception as e:
                    print(f"Failed to optimize {filepath}: {e}")
            elif file.lower().endswith('.png'):
                filepath = os.path.join(root, file)
                try:
                    img = Image.open(filepath)
                    max_size = (1920, 1920)
                    img.thumbnail(max_size, Image.Resampling.LANCZOS)
                    img.save(filepath, "PNG", optimize=True)
                    print(f"Optimized {filepath}")
                except Exception as e:
                    print(f"Failed to optimize {filepath}: {e}")

def gzip_files(directory):
    for root, dirs, files in os.walk(directory):
        for file in files:
            if file.endswith(('.html', '.css', '.js')):
                filepath = os.path.join(root, file)
                with open(filepath, 'rb') as f_in:
                    with gzip.open(filepath + '.gz', 'wb') as f_out:
                        shutil.copyfileobj(f_in, f_out)
                print(f"Gzipped {filepath}")

if __name__ == "__main__":
    target_dir = "c:/Users/3bd33/Downloads/publication-93a1b5"
    optimize_images(target_dir)
    gzip_files(target_dir)
