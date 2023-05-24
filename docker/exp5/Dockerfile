# 使用该镜像作为基础镜像
FROM php:fpm

# 安装mysql驱动
RUN docker-php-ext-install pdo pdo_mysql

# 拷贝程序文件到指定目录
COPY ./* /app/php/