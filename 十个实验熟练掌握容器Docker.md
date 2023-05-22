# 十个实验熟练掌握Docker
## 目标
1. 用Docker搭建一套三层架构的Web系统（nodejs+PHP+MySQL）
2. 用Docker进行日常的程序开发、配置和发布
```plantuml
@startuml
top to bottom direction

agent 浏览器 as br
node front [
    <b>Nginx
    ....
    静态文件
]
node backend [
    <b>后端
    ....
    PHP-FPM
]
database db [
    <b>数据库
    ....
    MySql
]
br -> front
front -> backend
backend -> db
@enduml
```
## 准备
1. 安装docker desktop
2. 克隆git项目:http://git.tmeoa.com/TMEIT/container-step-by-step

# 实验一 启动Nginx服务
## 目标
1. 用公共镜像启动一个Nginx服务，并能通过浏览器访问
## 目的
1. 掌握容器的启动、停止和删除操作
## 实验步骤
### 运行nginx
1. 前台运行
    ```shell
    docker run nginx
    ```
2. 后台运行
    ```shell
    docker run -d nginx
    ```
### 查看容器运行状况
```shell
docker ps
# 不加参数，查看正在运行的参数
# -a 查看全部容器，包括已停止的
```
### 停止和启动容器
```shell
 # 停止容器
 docker stop <name or id>
 # 或者
 # docker kill <name or id>
 # 启动容器
 docker start <name or id>
```
### 暴露容器端口
1. 启动新的nginx容器
    ```shell
    docker run -d -p 8080:80 nginx
    ```
2. 打开浏览器，访问：http://127.0.0.1:8080
```plantuml
@startuml
agent 浏览器 as br
node Docker服务器{
    port 8080
    node Nginx容器{
        port 80
        rectangle nginx
    }
    8080 --> 80
    ' 80 ... nginx
}
br --> 8080
@enduml
```
### 删除容器
```shell
# 容器停止状态下执行
docker rm <name or id>
```

# 实验二 Nginx访问自定义静态文件
## 目标
1. 修改Nginx配置，并能通过浏览器访问指定的静态文件
## 目的
1. 了解如何拷贝本地文件到容器
1. 了解如何拷贝容器文件到本地
3. 掌握如何挂载本地文件到容器
## 实验步骤
### 文件拷贝方式
1. 启动nginx
    ```bash
    docker run -d -p 8081:80 nginx
    ```
2. 拷贝静态文件到容器指定目录
    ```bash
    docker cp dist/ <id or name>:/usr/share/nginx/html/
    ```
4. 浏览器访问静态文件
### 挂载文件方式
1. 启动nginx并挂载文件夹(或文件)
    ```bash
    docker run -d -p 8082:80  -v ${PWD}/dist:/usr/share/nginx/html nginx
    # 或
    #  docker run -d  -v ${PWD}/dist/index.html:/usr/share/nginx/html/index.html ngin
    ```
4. 浏览器访问

# 实验三 启动后端服务
## 目标
1. 启动后端服务，通过Nginx转发HTTP请求
2. 通过客户端访问后端服务
## 目的
1. 理解Docker默认的容器网络环境
## 实验步骤
1. 启动php-fpm容器
2. 准备

# 实验四 启动并初始化数据库
## 目标
1. 启动MySQL数据库
2. 通过MySQL容器初始化数据库
3. 数据持久化
## 目的
1. 了解如何查找和获取公共镜像版本
2. 理解容器环境隔离性和临时性
2. 理解容器存储原理
## 实验步骤

# 实验五 创建后端镜像
## 目标
1. 后端程序更新后，不再依赖本地文件
## 目的
1. 掌握Dockerfile基本使用方法
2. 理解容器镜像结构
## 实验步骤
了解在容器中修改文件方法和限制

# 实验六 自动化构建前端镜像
## 目标
1. 通过Dockerfile构建前端镜像
2. 前端镜像中只包含必要的静态文件
## 目的
1. 掌握如何利用容器构建编译环境方法
2. 掌握Dockerfile高级使用技巧
## 实验步骤

# 实验七 镜像的分发与镜像仓库的使用
## 目标
1. 通过镜像导出、导入实现镜像分发
2. 通过镜像上传、下载到镜像仓库实现镜像分发
## 目的
1. 掌握如何使用镜像私有化镜像仓库
2. 理解容器化软件分发方式
## 实验步骤

# 实验八 

# 实验九 问题排查

# 实验十 了解容器技术核心原理（选做）
### ps\netstat 命令