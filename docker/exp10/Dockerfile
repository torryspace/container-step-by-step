FROM nginx:1.22

COPY ./mystart.sh /mystart.sh
RUN chmod +x /mystart.sh

# 正常启动 
CMD [ "nginx", "-g", "daemon off;" ]
# 启动脚本中带 &
# ENTRYPOINT [ "/mystart.sh" ]
# 后台运行主程序
# ENTRYPOINT [ "nginx" ]
