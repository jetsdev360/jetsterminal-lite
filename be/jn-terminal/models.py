from lib2to3.btm_matcher import BottomMatcher
# from sqlite3 import SQLITE_IOERR_CHECKRESERVEDLOCK
from sqlalchemy import Column, String, Boolean, DateTime, Numeric
from sqlalchemy.ext.declarative import declarative_base

Base = declarative_base()

class HardwareHealth(Base):
    __tablename__ = 'hardware_health'

    tid_original = Column(String, primary_key=True)
    item = Column(String, primary_key=True)
    is_present = Column(String)
    is_working = Column(String)
    specification = Column(String)
    remarks = Column(String)
    realization_date = Column(DateTime)
    foto = Column(String)

class SurveyRebranding(Base):
    __tablename__ = 'survey_rebranding'

    id_terminal = Column(String, primary_key=True)
    booth = Column(String)
    sticker = Column(String)
    securebox = Column(String)
    foto_atm = Column(String)
    foto_sekitar = Column(String)
    id_sekitar = Column(String)
    foto_pylon = Column(String)
    nama = Column(String)
    tanggal = Column(DateTime)
    kodepos = Column(String)
    latitude = Column(Numeric(5,11))
    longitude = Column(Numeric(5,11))