FROM python:3.11-slim
RUN apt-get update && apt-get install -y --no-install-recommends ffmpeg curl unzip ca-certificates && curl -fsSL https://deno.land | DENO_INSTALL=/usr/local sh && apt-get purge -y curl unzip && apt-get autoremove -y && rm -rf /var/lib/apt/lists/*
RUN pip install --no-cache-dir --upgrade fastapi uvicorn "yt-dlp[default]"
COPY live.py cookies.txt /
CMD ["uvicorn", "live:app", "--host", "0.0.0.0", "--port", "10000"]
