import os
import re
import ast
import asyncio
import aiofiles
import aioodbc
import xml.etree.ElementTree as ET
import time
import base64
from io import BytesIO
from PIL import Image, ImageDraw
from ultralytics import YOLO
import aiomysql 
from aiomysql import IntegrityError
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime

async def read_xml_file(file_path, queue):
    async with aiofiles.open(file_path, 'r', encoding='utf-8') as file:
        content = await file.read()

    with open('filepath.txt', "w") as file:
        file.write(file_path)
    xml_tree = ET.fromstring(content)
    vehicleid= xml_tree.findtext('VehicleID')
    plate = xml_tree.findtext('Plate')
    date_local = xml_tree.findtext('DateLocal')
    time_local = xml_tree.findtext('TimeLocal')
    sharp_name = xml_tree.findtext('SharpName')
    context_image = xml_tree.findtext('ContextImage')
    plate_image = xml_tree.findtext('PlateImage')
    
    data = {
        'VehicleID' :vehicleid,
        'Plate': plate,
        'DateLocal': date_local,
        'TimeLocal': time_local,
        'SharpName': sharp_name,
        'ContextImage': context_image,
        'PlateImage': plate_image,
        'Path' : file_path
    }

    # Put the data in the queue
    await queue.put(data)
async def read_all_xml_files(folder_path, queue):
    one_hour_ago = time.time() - 3700000

    tasks = []
    for filename in os.listdir(folder_path):
        if filename.endswith('.xml'):
            file_path = os.path.join(folder_path, filename)
            file_creation_time = os.path.getmtime(file_path)  # Get file's last modification time

            if file_creation_time >= one_hour_ago:  # Check if the file was modified within the last hour
                tasks.append(read_xml_file(file_path, queue))
    await asyncio.gather(*tasks)
    await queue.put(None)


async def main():
    model = YOLO(r"D:\Yolo_v8\offence_detection_v2.pt")
    folder_path = r'D:\ALPR XML' 
    # ssms_conn = await connect_ssms() 
    queue = asyncio.Queue()
    reader_task = asyncio.create_task(read_all_xml_files(folder_path, queue))
    # tasks.append(asyncio.create_task(read_xml_file(folder_path, queue)))
    print(f"Queue size: {queue.qsize()}")

    print("Starting processing...")
    while True:
        print("in loop")
        data = await queue.get()
        print('after data')
    await reader_task
asyncio.run(main())