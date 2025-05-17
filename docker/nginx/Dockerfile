# FROM nginx:1.26.3-alpine

# # 証明書と設定ファイルをコピー
# COPY ./nginx/conf/nginx.conf /etc/nginx/nginx.conf
# COPY ./nginx/ssl /etc/nginx/ssl

FROM nginx:1.26.3-alpine

# logrotate と cron をインストール
RUN apk add --no-cache logrotate dcron

# ログディレクトリを念のため作成
RUN mkdir -p /var/log/nginx

# www-dataを作成
RUN adduser -u 33 -G www-data -D www-data

# 証明書と設定ファイルをコピー
COPY ./nginx/conf/nginx.conf /etc/nginx/nginx.conf
COPY ./nginx/ssl /etc/nginx/ssl

# logrotate 設定ファイルを追加（別途作成する）
COPY ./nginx/conf/nginx-logrotate.conf /etc/logrotate.d/nginx

# cronジョブ（毎日深夜0時にlogrotate実行）を追加
RUN echo "0 0 * * * /usr/sbin/logrotate /etc/logrotate.conf" >> /etc/crontabs/root

# cronとnginxを同時に起動
CMD crond && nginx -g 'daemon off;'
