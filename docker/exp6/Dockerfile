# 指定构建环境用的基础镜像
FROM node:19 AS builder

# 指定后续操作的工作目录
WORKDIR /app/my-vue-app

# 拷贝依赖声明文件(缓存优化)
COPY ./vuejs/my-vue-app/package*.json ./
COPY ./vuejs/my-vue-app/*.js ./
# 安装依赖包
RUN npm install --registry=http://registry.npmmirror.com
# 拷贝源代码
COPY ./vuejs/my-vue-app/src ./src
# 构建
RUN npm run build

##################
# 目标镜像使用的基础镜像
FROM nginx:stable
# 从构建环境的容器中拷贝静态文件
COPY --from=builder /app/my-vue-app/dist /app/dist
# 拷贝nginx配置文件
COPY nginx_configs/default.conf /etc/nginx/conf.d/default.conf

