import os
import asyncio
import aiofiles
import xml.etree.ElementTree as ET
import time
import base64
from io import BytesIO
from PIL import Image
from ultralytics import YOLO
import aiomysql  # Change to aiomysql for MySQL
from aiomysql import IntegrityError
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime

current_time = datetime.now()

print("Program Start at ",current_time)
# ThreadPoolExecutor for image saving
executor = ThreadPoolExecutor()

# Convert base64 string to image
async def str_to_img(base64_string):
    image_data = base64.b64decode(base64_string)
    image = Image.open(BytesIO(image_data))
    return image

# Save image asynchronously
async def save_image(image, plate, suffix=""):
    def save():
        filename = f"{plate}_{suffix}.jpg" if suffix else f"{plate}.jpg"
        image_path = os.path.join(r'D:\Yolo_v8\yolo_v8_data', filename)  # Modify path as needed
        image.save(image_path)
        return filename

    # Run the save function in a ThreadPoolExecutor to avoid blocking the event loop
    loop = asyncio.get_running_loop()
    return await loop.run_in_executor(executor, save)

# Connect to the MySQL database
async def get_db_connection():
    return await aiomysql.connect(
        host="localhost",
        port=3306,
        user="root",          
        password="",         
        db="echallan-system"  
    )
"""
async def push_to_db(data, context_image_path, plate_image_path, violation_type,entry_status):
    conn = await get_db_connection()
    try:
        async with conn.cursor() as cursor:
            # Prepare the SQL query to insert data into the challan_list_dummy table
            insert_query = '''
                INSERT INTO challan_list (
                    vehicle_no, violation_type, date, location, 
                    image_capture, vehicle_no_image,challan_verified_status,Xml_name	
                ) VALUES (
                    %s, %s, %s, %s,
                    %s,%s,%s,%s
                )
            '''
            update_query = '''
                UPDATE challan_list
                SET 
                    violation_type = %s,
                    location = %s,
                    image_capture = %s,
                    vehicle_no_image = %s,
                    challan_verified_status = %s,
                    Xml_name = %s
                WHERE vehicle_no = %s
                AND date = %s
            '''


            # Example data to insert
            # transaction_no = f"TXN{int(time.time())}"
            vehicle_no = data['Plate']
            violation_type = violation_type
            date = datetime.strptime(f"{data['DateLocal']} {data['TimeLocal']}", "%m/%d/%Y %H:%M:%S")
            Time = datetime.strptime(data['TimeLocal'], "%H:%M:%S").time()
            location = data['SharpName']
            image_capture = context_image_path
            vehicle_no_image = plate_image_path
            challan_verified_status	= entry_status	
            Xml_name = data['Path']
            # is_contextimage_checked = "YES"
            
            # Execute the insert query
            await cursor.execute(insert_query,
                (vehicle_no, violation_type, date, location, 
                image_capture, vehicle_no_image,challan_verified_status,Xml_name)
            )
            await conn.commit()
    except pymysql.MySQLError as e:
        if e.args[0] == 1062:
            await cursor.execute(update_query,
                (vehicle_no, violation_type, date, location, 
                image_capture, vehicle_no_image,challan_verified_status,Xml_name)
            )
            print("Data Updated")
            await conn.commit()


    except Exception as e:


        print(f"Error saving to database: {e}")
    
    finally:
        conn.close()"""
async def push_to_db(data, context_image_path, plate_image_path, violation_type, entry_status):
    conn = await get_db_connection()
    try:
        async with conn.cursor() as cursor:
            insert_query = '''
                INSERT INTO challan_list (
                    vehicle_no, violation_type, date, location, 
                    image_capture, vehicle_no_image, challan_verified_status, Xml_name	
                ) VALUES (
                    %s, %s, %s, %s,
                    %s, %s, %s, %s
                )
            '''
            update_query = '''
                UPDATE challan_list
                SET 
                    violation_type = %s,
                    location = %s,
                    image_capture = %s,
                    vehicle_no_image = %s,
                    challan_verified_status = %s,
                    Xml_name = %s
                WHERE vehicle_no = %s
                AND date = %s
            '''

            vehicle_no = data['Plate']
            date = datetime.strptime(f"{data['DateLocal']} {data['TimeLocal']}", "%m/%d/%Y %H:%M:%S")
            location = data['SharpName']
            image_capture = context_image_path
            vehicle_no_image = plate_image_path
            challan_verified_status = entry_status
            Xml_name = data['Path']

            try:
                # Attempt to insert the new record
                await cursor.execute(insert_query, 
                    (vehicle_no, violation_type, date, location, 
                     image_capture, vehicle_no_image, challan_verified_status, Xml_name)
                )
                await conn.commit()
                print("Data inserted successfully")
            except IntegrityError as e:
                if e.args[0] == 1062:  # Duplicate entry error code
                    # Update the existing record
                    await cursor.execute(update_query,
                        (violation_type, location, image_capture, vehicle_no_image, 
                         challan_verified_status, Xml_name, vehicle_no, date)
                    )
                    await conn.commit()
                    print("Data updated successfully")
                else:
                    # Reraise the exception if it's not a duplicate entry error
                    raise e
    except Exception as e:
        print(f"Error saving to database: {e}")
    finally:
        conn.close()

# Read XML file asynchronously and extract specific elements
async def read_xml_file(file_path, queue):
    async with aiofiles.open(file_path, 'r', encoding='utf-8') as file:
        content = await file.read()
    xml_tree = ET.fromstring(content)
    
    # Extract specific elements
    plate = xml_tree.findtext('Plate')
    date_local = xml_tree.findtext('DateLocal')
    time_local = xml_tree.findtext('TimeLocal')
    sharp_name = xml_tree.findtext('SharpName')
    context_image = xml_tree.findtext('ContextImage')
    plate_image = xml_tree.findtext('PlateImage')
    
    data = {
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

# Read all XML files modified within the last hour asynchronously
async def read_all_xml_files(folder_path, queue):
    one_hour_ago = time.time() - 3600

    tasks = []
    for filename in os.listdir(folder_path):
        if filename.endswith('.xml'):
            file_path = os.path.join(folder_path, filename)
            file_creation_time = os.path.getmtime(file_path)  # Get file's last modification time

            if file_creation_time >= one_hour_ago:  # Check if the file was modified within the last hour
                tasks.append(read_xml_file(file_path, queue))
    
    # Start tasks
    await asyncio.gather(*tasks)
    
    # Signal that no more files are coming
    await queue.put(None)

# Main function
async def main():
    model = YOLO(r"D:\Yolo_v8\best.pt")
    folder_path = r'D:\ALPR XML' 
    
    queue = asyncio.Queue()
    reader_task = asyncio.create_task(read_all_xml_files(folder_path, queue))
    print("Starting processing...")
    while True:
        data = await queue.get()
        if data is None:  # No more data to process
            break
        
        plate = data['Plate']
        print(f"Processing plate: {plate}")
        context_image = data['ContextImage']
        plate_image = data['PlateImage']

        if context_image:
            context_img = await str_to_img(context_image)
            result = model.predict(context_img, max_det = 1,conf = 0.75)
            
            if 1.0 in result[0].boxes.cls or 2.0 in result[0].boxes.cls:
                violation_type = "6448"
                entry_status = "without Helmet"
                context_image_path = await save_image(result[0], plate, "context")
                plate_image_path = None
                if plate_image:
                    plate_img = await str_to_img(plate_image)
                    plate_image_path = await save_image(plate_img, plate, "plate")
                await push_to_db(data, context_image_path, plate_image_path, violation_type,entry_status)
                print(f"Violation detected for {plate}. Details pushed to the database.")
            elif 4.0 in result[0].boxes.cls:
                violation_type = "6447"
                entry_status	="Tripple riding"
                context_image_path = await save_image(result[0], plate, "context")
                plate_image_path = None
                if plate_image:
                    plate_img = await str_to_img(plate_image)
                    plate_image_path = await save_image(plate_img, plate, "plate")
                await push_to_db(data, context_image_path, plate_image_path, violation_type,entry_status)
                print(f"Violation detected for {plate}. Details pushed to the database.")
            
    await reader_task  # Ensure the reader task completes

# Run the main function
asyncio.run(main())